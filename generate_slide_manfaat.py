from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.dml.color import RGBColor
from pptx.enum.text import PP_ALIGN, MSO_ANCHOR
from pptx.enum.shapes import MSO_SHAPE

prs = Presentation()
prs.slide_width = Inches(13.333)
prs.slide_height = Inches(7.5)

slide = prs.slides.add_slide(prs.slide_layouts[6])

# === BACKGROUND ===
bg = slide.background
fill = bg.fill
fill.solid()
fill.fore_color.rgb = RGBColor(0x0F, 0x17, 0x2A)

# === Accent bars ===
left_bar = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0), Inches(0), Inches(0.08), Inches(7.5))
left_bar.fill.solid()
left_bar.fill.fore_color.rgb = RGBColor(0x6C, 0x5C, 0xE7)  # Purple accent
left_bar.line.fill.background()

top_line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.08), Inches(0), Inches(13.253), Inches(0.04))
top_line.fill.solid()
top_line.fill.fore_color.rgb = RGBColor(0x6C, 0x5C, 0xE7)
top_line.line.fill.background()

# === Section Label ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(0.45), Inches(6), Inches(0.4))
tf = txBox.text_frame
p = tf.paragraphs[0]
p.text = "MANFAAT  |  EduGaeni LMS"
p.font.size = Pt(11)
p.font.color.rgb = RGBColor(0x6C, 0x5C, 0xE7)
p.font.bold = True
p.font.name = "Segoe UI"

# === Main Title ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.0), Inches(11.5), Inches(1.0))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Apa Manfaat Menggunakan EduGaeni?"
p.font.size = Pt(42)
p.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
p.font.bold = True
p.font.name = "Segoe UI"

# === Subtitle ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.9), Inches(11.5), Inches(0.7))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Manfaat nyata untuk siswa, pengajar, lembaga pendidikan, dan perusahaan"
p.font.size = Pt(16)
p.font.color.rgb = RGBColor(0xA0, 0xAE, 0xC0)
p.font.name = "Segoe UI"

# ============================================================
# 4 KOLOM — Untuk Siswa, Pengajar, Lembaga, Perusahaan
# ============================================================
columns = [
    {
        "header": "Untuk Siswa / Peserta",
        "color": RGBColor(0x00, 0xD4, 0xAA),  # Teal
        "items": [
            "Belajar kapan saja & di mana saja lewat HP atau laptop",
            "Materi terstruktur: video, PDF, quiz — tidak bingung harus mulai dari mana",
            "Dapat sertifikat digital resmi setelah menyelesaikan kursus",
            "Progres belajar tersimpan otomatis — bisa lanjut kapan saja",
            "Biaya lebih terjangkau dibanding kursus konvensional",
        ]
    },
    {
        "header": "Untuk Pengajar / Instruktur",
        "color": RGBColor(0x00, 0x91, 0xFF),  # Blue
        "items": [
            "Upload materi sekali, bisa diakses ribuan siswa tanpa ulang mengajar",
            "Pantau progres & nilai setiap siswa secara otomatis",
            "Quiz & ujian dikoreksi otomatis — hemat waktu koreksi manual",
            "Jangkau siswa di seluruh Indonesia tanpa batasan ruang kelas",
            "Fokus ke kualitas mengajar, bukan urusan administrasi",
        ]
    },
    {
        "header": "Untuk Lembaga Pendidikan",
        "color": RGBColor(0x6C, 0x5C, 0xE7),  # Purple
        "items": [
            "Tidak perlu sewa ruang kelas tambahan atau cetak modul fisik",
            "Kelola ratusan kursus & ribuan siswa dalam satu dashboard",
            "Sistem pembayaran otomatis — tidak perlu tagih manual",
            "Data & laporan lengkap untuk evaluasi kualitas pembelajaran",
            "Penuhi regulasi Permendikbudristek No. 53/2023 tentang sistem pembelajaran interaktif",
        ]
    },
    {
        "header": "Untuk Perusahaan",
        "color": RGBColor(0xFD, 0xCB, 0x6E),  # Gold
        "items": [
            "Pangkas biaya training konvensional hingga signifikan",
            "Karyawan belajar tanpa meninggalkan pekerjaan berhari-hari",
            "Hasil pelatihan terukur — HR tahu siapa kompeten, siapa butuh bimbingan",
            "Penuhi kewajiban UU No. 13/2003 & PP 31/2006 tentang pelatihan kerja",
            "Standar pelatihan seragam untuk semua cabang & lokasi",
        ]
    },
]

col_width = Inches(2.85)
col_height = Inches(4.2)
start_x = Inches(0.8)
start_y = Inches(2.7)
gap_x = Inches(0.2)

for i, col_data in enumerate(columns):
    x = start_x + i * (col_width + gap_x)
    y = start_y

    # Column card background
    card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, y, col_width, col_height)
    card.fill.solid()
    card.fill.fore_color.rgb = RGBColor(0x16, 0x21, 0x3A)
    card.line.color.rgb = RGBColor(0x2A, 0x3A, 0x55)
    card.line.width = Pt(1)

    # Color accent top bar on card
    accent = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, y, col_width, Inches(0.06))
    accent.fill.solid()
    accent.fill.fore_color.rgb = col_data["color"]
    accent.line.fill.background()

    # Header
    txBox = slide.shapes.add_textbox(x + Inches(0.18), y + Inches(0.2), col_width - Inches(0.36), Inches(0.4))
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = col_data["header"]
    p.font.size = Pt(13)
    p.font.color.rgb = col_data["color"]
    p.font.bold = True
    p.font.name = "Segoe UI"

    # Divider line
    divider = slide.shapes.add_shape(
        MSO_SHAPE.RECTANGLE,
        x + Inches(0.18), y + Inches(0.6),
        col_width - Inches(0.36), Inches(0.015)
    )
    divider.fill.solid()
    divider.fill.fore_color.rgb = RGBColor(0x2A, 0x3A, 0x55)
    divider.line.fill.background()

    # Bullet items
    txBox = slide.shapes.add_textbox(x + Inches(0.18), y + Inches(0.7), col_width - Inches(0.36), Inches(3.3))
    tf = txBox.text_frame
    tf.word_wrap = True

    for j, item in enumerate(col_data["items"]):
        if j == 0:
            p = tf.paragraphs[0]
        else:
            p = tf.add_paragraph()

        p.text = f"\u2713  {item}"
        p.font.size = Pt(9.5)
        p.font.color.rgb = RGBColor(0xC0, 0xCC, 0xDD)
        p.font.name = "Segoe UI"
        p.line_spacing = Pt(13)
        p.space_after = Pt(6)

# === Bottom bar ===
bottom_bar = slide.shapes.add_shape(
    MSO_SHAPE.RECTANGLE, Inches(0), Inches(7.1), Inches(13.333), Inches(0.4)
)
bottom_bar.fill.solid()
bottom_bar.fill.fore_color.rgb = RGBColor(0x0A, 0x10, 0x1F)
bottom_bar.line.fill.background()

txBox = slide.shapes.add_textbox(Inches(0.8), Inches(7.12), Inches(11.5), Inches(0.35))
tf = txBox.text_frame
tf.vertical_anchor = MSO_ANCHOR.MIDDLE
p = tf.paragraphs[0]
p.text = "Satu platform — manfaat untuk semua pihak dalam ekosistem pendidikan & pelatihan"
p.font.size = Pt(10)
p.font.color.rgb = RGBColor(0x6C, 0x5C, 0xE7)
p.font.bold = True
p.font.name = "Segoe UI"
p.alignment = PP_ALIGN.CENTER

# === Save ===
output_path = "/Users/gema_dev/Downloads/encore-lms/EduGaeni_Manfaat.pptx"
prs.save(output_path)
print(f"Slide saved to: {output_path}")
