<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$attendanceModel = new Attendance();

$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';
$eventId = $_GET['event'] ?? 0;

if (!in_array($status, ['hadir', 'izin', 'tidak_hadir'])) {
    setFlash('danger', 'Status tidak valid');
    redirect('/dashboard/attendance');
}

$attendance = $attendanceModel->find($id);

if (!$attendance) {
    setFlash('danger', 'Data absensi tidak ditemukan');
    redirect('/dashboard/attendance');
}

if ($attendanceModel->updateStatus($id, $status)) {
    Auth::logActivity('update_attendance', 'Updated attendance status to: ' . $status);
    setFlash('success', 'Status absensi berhasil diperbarui');
} else {
    setFlash('danger', 'Gagal memperbarui status');
}

redirect('/dashboard/attendance/event.php?id=' . $eventId);
