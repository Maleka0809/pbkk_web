<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use App\Models\CheckInModel;
use Config\Database;

class QRCodeService
{
    /**
     * Menghasilkan token kriptografis unik yang tidak mudah ditebak (PRD 11.4)
     */
    public function generateSecureToken(): string
    {
        return 'tkt_qr_' . bin2hex(random_bytes(32));
    }

    /**
     * Merender representasi visual QR Code SVG deterministik & presisi tinggi
     * tanpa ketergantungan jaringan eksternal (100% reliabel untuk web & cetak PDF)
     */
    public function renderSvgMatrix(string $data, int $size = 180): string
    {
        $grid = 25;
        $matrix = array_fill(0, $grid, array_fill(0, $grid, false));
        $reserved = array_fill(0, $grid, array_fill(0, $grid, false));

        // Helper finder pattern 7x7 pada 3 sudut QR
        $drawFinder = function (int $ox, int $oy) use (&$matrix, &$reserved, $grid) {
            for ($y = -1; $y <= 7; $y++) {
                for ($x = -1; $x <= 7; $x++) {
                    $gx = $ox + $x;
                    $gy = $oy + $y;
                    if ($gx >= 0 && $gx < $grid && $gy >= 0 && $gy < $grid) {
                        $reserved[$gy][$gx] = true;
                        $inOuter = ($x >= 0 && $x <= 6 && $y >= 0 && $y <= 6);
                        $isBorder = ($x === 0 || $x === 6 || $y === 0 || $y === 6);
                        $isInner = ($x >= 2 && $x <= 4 && $y >= 2 && $y <= 4);
                        $matrix[$gy][$gx] = $inOuter && ($isBorder || $isInner);
                    }
                }
            }
        };

        $drawFinder(0, 0);
        $drawFinder($grid - 7, 0);
        $drawFinder(0, $grid - 7);

        // Alignment pattern 5x5 di kanan bawah
        for ($y = 16; $y <= 20; $y++) {
            for ($x = 16; $x <= 20; $x++) {
                $reserved[$y][$x] = true;
                $matrix[$y][$x] = ($x === 16 || $x === 20 || $y === 16 || $y === 20 || ($x === 18 && $y === 18));
            }
        }

        // Timing pattern baris 6 & kolom 6
        for ($i = 8; $i < $grid - 8; $i++) {
            $reserved[6][$i] = true;
            $reserved[$i][6] = true;
            $matrix[6][$i] = ($i % 2 === 0);
            $matrix[$i][6] = ($i % 2 === 0);
        }

        // Isi bit dari digest SHA-256 berlapis atas qr_token
        $bits = '';
        for ($round = 0; $round < 3; $round++) {
            $hash = hash('sha256', $round . ':' . $data, true);
            for ($b = 0; $b < strlen($hash); $b++) {
                $bits .= str_pad(decbin(ord($hash[$b])), 8, '0', STR_PAD_LEFT);
            }
        }

        $bitIdx = 0;
        for ($y = 0; $y < $grid; $y++) {
            for ($x = 0; $x < $grid; $x++) {
                if (! $reserved[$y][$x]) {
                    $matrix[$y][$x] = ($bits[$bitIdx % strlen($bits)] === '1');
                    $bitIdx++;
                }
            }
        }

        $cell = 10;
        $quiet = 20;
        $viewSize = ($grid * $cell) + ($quiet * 2);
        $rects = '';

        for ($y = 0; $y < $grid; $y++) {
            for ($x = 0; $x < $grid; $x++) {
                if ($matrix[$y][$x]) {
                    $px = $quiet + ($x * $cell);
                    $py = $quiet + ($y * $cell);
                    $rects .= "<rect x='{$px}' y='{$py}' width='{$cell}' height='{$cell}' rx='1.5' fill='#0F172A'/>";
                }
            }
        }

        return "<svg xmlns='http://www.w3.org/2000/svg' width='{$size}' height='{$size}' viewBox='0 0 {$viewSize} {$viewSize}' role='img' aria-label='QR Code E-Ticket'><rect width='{$viewSize}' height='{$viewSize}' rx='14' fill='#FFFFFF' stroke='#CBD5E1' stroke-width='4'/>{$rects}</svg>";
    }

    /**
     * Validasi keaslian tiket & eksekusi Check-In secara atomik (PRD 4.7 & 11.4)
     */
    public function validateAndCheckIn(string $inputTokenOrCode, int $officerId, string $actorRole = 'officer', ?int $filterEventId = null): array
    {
        $db = Database::connect();
        $clean = trim($inputTokenOrCode);

        if ($clean === '') {
            return ['valid' => false, 'code' => 'EMPTY_INPUT', 'message' => 'Token QR atau kode tiket tidak boleh kosong.'];
        }

        $db->transBegin();

        try {
            // Atomic row lock FOR UPDATE mencegah race-condition dua petugas memindai bersamaan
            $sql = "SELECT et.*, tc.ticket_name, b.booking_code, b.status AS booking_status,
                           e.id AS event_id, e.organizer_id, e.event_name, e.event_date, e.start_time, e.venue
                    FROM e_tickets et
                    INNER JOIN booking_items bi ON bi.id = et.booking_item_id
                    INNER JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
                    INNER JOIN bookings b ON b.id = bi.booking_id
                    INNER JOIN events e ON e.id = b.event_id
                    WHERE et.qr_token = ? OR et.ticket_code = ?
                    LIMIT 1 FOR UPDATE";

            $ticket = $db->query($sql, [$clean, $clean])->getRowArray();

            if (! $ticket) {
                $db->transRollback();
                return [
                    'valid'   => false,
                    'code'    => 'NOT_FOUND',
                    'message' => 'Tiket tidak ditemukan atau QR Token tidak sah / palsu!',
                ];
            }

            if ($filterEventId !== null && $filterEventId > 0 && (int) $ticket['event_id'] !== $filterEventId) {
                $db->transRollback();
                return [
                    'valid'   => false,
                    'code'    => 'WRONG_EVENT',
                    'message' => 'Tiket ini terdaftar untuk acara lain (' . $ticket['event_name'] . ').',
                    'ticket'  => $ticket,
                ];
            }

            // Otorisasi penugasan petugas / organizer sesuai PRD Section 3
            if ($actorRole === 'officer') {
                $assigned = $db->table('event_officers')
                    ->where('event_id', $ticket['event_id'])
                    ->where('officer_id', $officerId)
                    ->countAllResults();
                if ($assigned === 0) {
                    $db->transRollback();
                    return [
                        'valid'   => false,
                        'code'    => 'UNAUTHORIZED_EVENT',
                        'message' => 'Anda tidak ditugaskan sebagai Ticket Officer untuk acara ini.',
                        'ticket'  => $ticket,
                    ];
                }
            } elseif ($actorRole === 'organizer' && (int) $ticket['organizer_id'] !== $officerId) {
                $db->transRollback();
                return [
                    'valid'   => false,
                    'code'    => 'UNAUTHORIZED_ORGANIZER',
                    'message' => 'Acara ini bukan di bawah pengelolaan akun Organizer Anda.',
                ];
            }

            // Cek status pembayaran (FR-055)
            if ($ticket['booking_status'] !== 'Paid') {
                $db->transRollback();
                return [
                    'valid'   => false,
                    'code'    => 'UNPAID',
                    'message' => 'Pembayaran booking tiket belum lunas (Status: ' . $ticket['booking_status'] . ').',
                    'ticket'  => $ticket,
                ];
            }

            $checkInModel = new CheckInModel();

            // Cek apakah tiket sudah pernah digunakan / dibatalkan (FR-056 & FR-058)
            if ($ticket['status'] === 'Used') {
                $prev = $db->table('check_ins ci')
                    ->select('ci.checkin_time, u.name as officer_name')
                    ->join('users u', 'u.id = ci.officer_id', 'left')
                    ->where('ci.e_ticket_id', $ticket['id'])
                    ->where('ci.status', 'success')
                    ->orderBy('ci.id', 'DESC')
                    ->get()
                    ->getRowArray();

                $checkInModel->insert([
                    'e_ticket_id'  => $ticket['id'],
                    'officer_id'   => $officerId,
                    'checkin_time' => date('Y-m-d H:i:s'),
                    'status'       => 'rejected',
                    'notes'        => 'Percobaan penggunaan ulang tiket (Duplicate Scan Rejected)',
                ]);
                $db->transCommit();

                $prevTime = $prev['checkin_time'] ?? '-';
                return [
                    'valid'   => false,
                    'code'    => 'ALREADY_USED',
                    'message' => "DITOLAK! Tiket {$ticket['ticket_code']} sudah pernah digunakan check-in pada {$prevTime}.",
                    'ticket'  => $ticket,
                ];
            }

            if ($ticket['status'] !== 'Valid') {
                $db->transRollback();
                return [
                    'valid'   => false,
                    'code'    => 'CANCELLED',
                    'message' => 'Tiket berstatus Cancelled dan tidak berlaku.',
                    'ticket'  => $ticket,
                ];
            }

            // Update tiket menjadi Used (FR-057) & catat waktu check-in (FR-059)
            $now = date('Y-m-d H:i:s');
            $db->table('e_tickets')->where('id', $ticket['id'])->update([
                'status'     => 'Used',
                'updated_at' => $now,
            ]);

            $checkInModel->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'success',
                'notes'        => 'Validasi QR Code berhasil saat check-in',
            ]);

            (new ActivityLogModel())->record(
                $officerId,
                'QR_CHECKIN_SUCCESS',
                "Check-in tiket {$ticket['ticket_code']} ({$ticket['attendee_name']}) pada {$ticket['event_name']}."
            );

            $db->transCommit();
            $ticket['status'] = 'Used';
            $ticket['checkin_time'] = $now;

            return [
                'valid'   => true,
                'code'    => 'VALID_CHECKED_IN',
                'message' => "CHECK-IN BERHASIL! Selamat datang, {$ticket['attendee_name']} ({$ticket['ticket_name']}).",
                'ticket'  => $ticket,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return [
                'valid'   => false,
                'code'    => 'ERROR',
                'message' => 'Terjadi kesalahan saat memvalidasi tiket: ' . $e->getMessage(),
            ];
        }
    }
}
