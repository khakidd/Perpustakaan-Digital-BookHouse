<?php
// 1. Panggil Library FPDF
require('fpdf/fpdf.php');

// 2. Koneksi & Auth
require 'auth_check.php';
include 'config/koneksi.php';

// Cek Member
if ($_SESSION['role'] != 'member') { exit; }

// 3. Ambil Data Transaksi
$id_pinjam = $_GET['id'];
$id_user   = $_SESSION['id'];

// Query Join (Loans + Books + Users)
// Kita filter WHERE user_id juga agar member tidak bisa cetak punya orang lain
$query = "SELECT loans.*, books.title, books.isbn, books.author_id, authors.name as author_name, users.nama as member_name, users.email 
          FROM loans 
          JOIN books ON loans.book_id = books.id 
          JOIN authors ON books.author_id = authors.id 
          JOIN users ON loans.user_id = users.id 
          WHERE loans.id = '$id_pinjam' AND loans.user_id = '$id_user'";

$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data peminjaman tidak ditemukan atau Anda tidak memiliki akses.");
}

// INISIALISASI PDF
$pdf = new FPDF('P', 'mm', 'A5');
$pdf->AddPage();

// A. HEADER (KOP SURAT)
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 7, 'BOOK HOUSE', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Jl. Kaliurang KM 4, Sleman, Yogyakarta', 0, 1, 'C');
$pdf->Cell(0, 5, 'Email: arsya@gmail.com', 0, 1, 'C');
$pdf->Ln(2);
$pdf->Cell(0, 1, '', 'B', 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'BUKTI PEMINJAMAN BUKU', 0, 1, 'C');
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(35, 6, 'No. Transaksi', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, '#TRX-' . str_pad($data['id'], 5, '0', STR_PAD_LEFT), 0, 1);

$pdf->Cell(35, 6, 'Peminjam', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, $data['member_name'], 0, 1);

$pdf->Cell(35, 6, 'Tanggal Cetak', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, date('d F Y H:i'), 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(65, 8, 'Judul Buku', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Tanggal Pinjam', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Jatuh Tempo', 1, 1, 'C', true);

// Isi Tabel
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(10, 8, '1', 1, 0, 'C');
$judul_pendek = substr($data['title'], 0, 35); 
$pdf->Cell(65, 8, $judul_pendek, 1, 0, 'L');
$pdf->Cell(30, 8, date('d/m/Y', strtotime($data['loan_date'])), 1, 0, 'C');
$pdf->Cell(25, 8, date('d/m/Y', strtotime($data['due_date'])), 1, 1, 'C');

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(30, 8, 'STATUS :', 0, 0);

if ($data['status'] == 'borrowed') {
    $pdf->SetTextColor(0, 128, 0);
    $status_text = "SEDANG DIPINJAM";
} elseif ($data['status'] == 'returned') {
    $pdf->SetTextColor(0, 0, 255);
    $status_text = "SUDAH DIKEMBALIKAN";
} else {
    $pdf->SetTextColor(255, 0, 0);
    $status_text = strtoupper($data['status']);
}

$pdf->Cell(0, 8, $status_text, 0, 1);
$pdf->SetTextColor(0, 0, 0);

$pdf->Ln(10);

// FOOTER (Tanda Tangan)
$pdf->SetFont('Arial', '', 10);

$y = $pdf->GetY();

$pdf->SetXY(10, $y);
$pdf->Cell(50, 5, 'Mengetahui,', 0, 1, 'C');
$pdf->Cell(10, 5, '', 0, 1);
$pdf->Cell(50, 5, 'Petugas Perpustakaan', 0, 1, 'C');
$pdf->Ln(15);
$pdf->Cell(50, 5, '( ........................... )', 0, 1, 'C');

$pdf->SetXY(80, $y); 
$pdf->Cell(50, 5, 'Peminjam,', 0, 1, 'C');
$pdf->Cell(10, 5, '', 0, 1);
$pdf->Cell(50, 5, '', 0, 1, 'C');
$pdf->Ln(15);
$pdf->SetX(80);
$pdf->Cell(50, 5, '( ' . $data['member_name'] . ' )', 0, 1, 'C');

$pdf->Output('I', 'Bukti_Pinjam_' . $id_pinjam . '.pdf');
?>