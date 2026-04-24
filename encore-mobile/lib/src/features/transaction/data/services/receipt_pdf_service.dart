import 'package:flutter/services.dart';
import 'package:intl/intl.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import '../../../../shared/models/transaction_model.dart';

class ReceiptPdfService {
  static final _currencyFormat =
      NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);

  static String _formatPrice(double price) => _currencyFormat.format(price);

  static String _methodLabel(String? method) {
    switch (method?.toLowerCase()) {
      case 'transfer':
        return 'Transfer Bank';
      case 'ewallet':
        return 'E-Wallet';
      case 'credit_card':
        return 'Kartu Kredit';
      default:
        return method ?? '-';
    }
  }

  static Future<pw.Document> generate(TransactionModel tx, {String? userName, String? userEmail}) async {
    final fontData = await rootBundle.load('assets/fonts/Poppins-Regular.ttf');
    final poppins = pw.Font.ttf(fontData);

    final pdf = pw.Document();
    final accent = PdfColor.fromHex('#00BECF');
    final dark = PdfColor.fromHex('#1F2937');
    final grey = PdfColor.fromHex('#9CA3AF');
    final green = PdfColor.fromHex('#10B981');
    final amber = PdfColor.fromHex('#F59E0B');
    final red = PdfColor.fromHex('#EF4444');

    PdfColor statusColor() {
      switch (tx.payment?.status?.toLowerCase()) {
        case 'paid':
        case 'success':
          return green;
        case 'pending':
          return amber;
        case 'failed':
        case 'expired':
          return red;
        default:
          return grey;
      }
    }

    final coursePrice = tx.course?.priceValue ?? tx.grandTotalValue;
    final hasDiscount = tx.course?.hasDiscount == true;
    final hasTxDiscount = tx.discountAmountValue > 0;

    pdf.addPage(
      pw.Page(
        pageFormat: PdfPageFormat.a4,
        margin: const pw.EdgeInsets.all(40),
        build: (context) {
          return pw.Column(
            crossAxisAlignment: pw.CrossAxisAlignment.start,
            children: [
              // Header
              pw.Row(
                mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
                children: [
                  pw.Column(
                    crossAxisAlignment: pw.CrossAxisAlignment.start,
                    children: [
                      pw.Text(
                        'EduGaeni',
                        style: pw.TextStyle(
                          font: poppins,
                          fontSize: 24,
                          fontWeight: pw.FontWeight.bold,
                          color: accent,
                        ),
                      ),
                      pw.SizedBox(height: 4),
                      pw.Text(
                        'Nota Transaksi',
                        style: pw.TextStyle(font: poppins, fontSize: 12, color: grey),
                      ),
                    ],
                  ),
                  pw.Container(
                    padding: const pw.EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: pw.BoxDecoration(
                      color: statusColor().shade(0.9),
                      borderRadius: pw.BorderRadius.circular(6),
                    ),
                    child: pw.Text(
                      tx.statusLabel,
                      style: pw.TextStyle(
                        font: poppins,
                        fontSize: 12,
                        fontWeight: pw.FontWeight.bold,
                        color: statusColor(),
                      ),
                    ),
                  ),
                ],
              ),

              pw.SizedBox(height: 8),
              pw.Divider(color: PdfColor.fromHex('#E5E7EB'), thickness: 1),
              pw.SizedBox(height: 16),

              // Transaction info
              _buildInfoRow(poppins, 'No. Transaksi', '#TRX-${tx.id}', dark, grey),
              pw.SizedBox(height: 8),
              _buildInfoRow(poppins, 'Tanggal', tx.formattedDate, dark, grey),
              if (userName != null) ...[
                pw.SizedBox(height: 8),
                _buildInfoRow(poppins, 'Nama', userName, dark, grey),
              ],
              if (userEmail != null) ...[
                pw.SizedBox(height: 8),
                _buildInfoRow(poppins, 'Email', userEmail, dark, grey),
              ],

              pw.SizedBox(height: 20),

              // Course detail section
              pw.Container(
                width: double.infinity,
                padding: const pw.EdgeInsets.all(16),
                decoration: pw.BoxDecoration(
                  color: PdfColor.fromHex('#F9FAFB'),
                  borderRadius: pw.BorderRadius.circular(8),
                  border: pw.Border.all(color: PdfColor.fromHex('#E5E7EB')),
                ),
                child: pw.Column(
                  crossAxisAlignment: pw.CrossAxisAlignment.start,
                  children: [
                    pw.Text(
                      'Detail Kursus',
                      style: pw.TextStyle(font: poppins, fontSize: 14, fontWeight: pw.FontWeight.bold, color: dark),
                    ),
                    pw.SizedBox(height: 12),
                    pw.Text(
                      tx.course?.title ?? 'Kursus #${tx.courseId}',
                      style: pw.TextStyle(font: poppins, fontSize: 13, fontWeight: pw.FontWeight.bold, color: dark),
                    ),
                    if (tx.course?.typeCourse != null) ...[
                      pw.SizedBox(height: 4),
                      pw.Text(
                        tx.course!.typeCourse!.name,
                        style: pw.TextStyle(font: poppins, fontSize: 11, color: accent),
                      ),
                    ],
                    if (tx.course?.instructorName != null) ...[
                      pw.SizedBox(height: 4),
                      pw.Text(
                        'Pengajar: ${tx.course!.instructorName!}',
                        style: pw.TextStyle(font: poppins, fontSize: 11, color: grey),
                      ),
                    ],
                  ],
                ),
              ),

              pw.SizedBox(height: 20),

              // Payment info
              pw.Text(
                'Informasi Pembayaran',
                style: pw.TextStyle(font: poppins, fontSize: 14, fontWeight: pw.FontWeight.bold, color: dark),
              ),
              pw.SizedBox(height: 10),
              _buildInfoRow(poppins, 'Metode Pembayaran', _methodLabel(tx.payment?.method), dark, grey),
              if (tx.hasVoucher) ...[
                pw.SizedBox(height: 8),
                _buildInfoRow(poppins, 'Kode Voucher', tx.voucher?.code ?? '-', dark, grey),
              ],

              pw.SizedBox(height: 20),

              // Order summary
              pw.Container(
                width: double.infinity,
                padding: const pw.EdgeInsets.all(16),
                decoration: pw.BoxDecoration(
                  borderRadius: pw.BorderRadius.circular(8),
                  border: pw.Border.all(color: PdfColor.fromHex('#E5E7EB')),
                ),
                child: pw.Column(
                  crossAxisAlignment: pw.CrossAxisAlignment.start,
                  children: [
                    pw.Text(
                      'Ringkasan Pembayaran',
                      style: pw.TextStyle(font: poppins, fontSize: 14, fontWeight: pw.FontWeight.bold, color: dark),
                    ),
                    pw.SizedBox(height: 12),

                    if (hasDiscount) ...[
                      _buildPriceRow(poppins, 'Harga Asli', _formatPrice(coursePrice), dark, grey, strikethrough: true),
                      pw.SizedBox(height: 6),
                      _buildPriceRow(
                        poppins,
                        'Diskon Kursus (-${tx.course!.discountPercent}%)',
                        '- ${_formatPrice(coursePrice - tx.course!.finalPrice)}',
                        green,
                        grey,
                      ),
                      pw.SizedBox(height: 6),
                      _buildPriceRow(poppins, 'Harga Kursus', _formatPrice(tx.course!.finalPrice), dark, grey),
                    ] else ...[
                      _buildPriceRow(poppins, 'Harga Kursus', _formatPrice(coursePrice), dark, grey),
                    ],

                    if (hasTxDiscount) ...[
                      pw.SizedBox(height: 6),
                      _buildPriceRow(poppins, 'Diskon Voucher', '- ${_formatPrice(tx.discountAmountValue)}', green, grey),
                    ],

                    pw.SizedBox(height: 10),
                    pw.Divider(color: PdfColor.fromHex('#E5E7EB'), thickness: 1),
                    pw.SizedBox(height: 10),

                    pw.Row(
                      mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
                      children: [
                        pw.Text(
                          'Total Bayar',
                          style: pw.TextStyle(font: poppins, fontSize: 14, fontWeight: pw.FontWeight.bold, color: dark),
                        ),
                        pw.Text(
                          _formatPrice(tx.grandTotalValue),
                          style: pw.TextStyle(font: poppins, fontSize: 14, fontWeight: pw.FontWeight.bold, color: accent),
                        ),
                      ],
                    ),
                  ],
                ),
              ),

              pw.Spacer(),

              // Footer
              pw.Divider(color: PdfColor.fromHex('#E5E7EB'), thickness: 0.5),
              pw.SizedBox(height: 8),
              pw.Center(
                child: pw.Text(
                  'Terima kasih telah bertransaksi di EduGaeni',
                  style: pw.TextStyle(font: poppins, fontSize: 10, color: grey),
                ),
              ),
              pw.SizedBox(height: 4),
              pw.Center(
                child: pw.Text(
                  'Dokumen ini digenerate otomatis dan sah tanpa tanda tangan',
                  style: pw.TextStyle(font: poppins, fontSize: 9, color: grey),
                ),
              ),
            ],
          );
        },
      ),
    );

    return pdf;
  }

  static pw.Widget _buildInfoRow(pw.Font font, String label, String value, PdfColor dark, PdfColor grey) {
    return pw.Row(
      mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
      children: [
        pw.Text(label, style: pw.TextStyle(font: font, fontSize: 11, color: grey)),
        pw.Text(value, style: pw.TextStyle(font: font, fontSize: 11, fontWeight: pw.FontWeight.bold, color: dark)),
      ],
    );
  }

  static pw.Widget _buildPriceRow(
    pw.Font font,
    String label,
    String value,
    PdfColor valueColor,
    PdfColor labelColor, {
    bool strikethrough = false,
  }) {
    return pw.Row(
      mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
      children: [
        pw.Text(label, style: pw.TextStyle(font: font, fontSize: 11, color: labelColor)),
        pw.Text(
          value,
          style: pw.TextStyle(
            font: font,
            fontSize: 11,
            color: valueColor,
            decoration: strikethrough ? pw.TextDecoration.lineThrough : null,
          ),
        ),
      ],
    );
  }
}
