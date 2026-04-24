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
left_bar.fill.fore_color.rgb = RGBColor(0x00, 0xD4, 0xAA)
left_bar.line.fill.background()

top_line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.08), Inches(0), Inches(13.253), Inches(0.04))
top_line.fill.solid()
top_line.fill.fore_color.rgb = RGBColor(0x00, 0xD4, 0xAA)
top_line.line.fill.background()

# === Section Label ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(0.45), Inches(6), Inches(0.4))
tf = txBox.text_frame
p = tf.paragraphs[0]
p.text = "INVESTOR PITCH  |  EduGaeni LMS"
p.font.size = Pt(11)
p.font.color.rgb = RGBColor(0x00, 0xD4, 0xAA)
p.font.bold = True
p.font.name = "Segoe UI"

# === Main Title ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.0), Inches(11.5), Inches(1.0))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Kenapa Harus EduGaeni?"
p.font.size = Pt(42)
p.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
p.font.bold = True
p.font.name = "Segoe UI"

# === Subtitle ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.9), Inches(11.5), Inches(0.7))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Membantu dunia pendidikan Indonesia menjadi lebih efisien, merata, dan berkualitas"
p.font.size = Pt(16)
p.font.color.rgb = RGBColor(0xA0, 0xAE, 0xC0)
p.font.name = "Segoe UI"

# ============================================================
# KEY POINTS — Manfaat & Efisiensi + Kebijakan Pemerintah
# ============================================================
key_points = [
    {
        "icon": "📚",
        "title": "Belajar Kapan Saja, Di Mana Saja",
        "desc": "Siswa tidak perlu hadir fisik — cukup akses kursus lewat HP atau laptop. Hemat waktu, biaya transportasi, dan fleksibel sesuai jadwal masing-masing. Selaras dengan visi Merdeka Belajar yang berpusat pada siswa."
    },
    {
        "icon": "🏫",
        "title": "Efisiensi untuk Lembaga Pendidikan",
        "desc": "Institusi tidak perlu sewa ruang kelas tambahan, cetak modul fisik, atau koordinasi jadwal rumit. Semua materi, ujian, dan sertifikat dikelola dalam satu platform digital secara otomatis."
    },
    {
        "icon": "🌍",
        "title": "Memeratakan Akses Pendidikan",
        "desc": "Kemenkopmk menegaskan bahwa LMS adalah solusi pemerataan pendidikan. Dengan 229,4 juta pengguna internet (APJII 2025), EduGaeni menjangkau siswa di pelosok yang sulit dijangkau pendidikan konvensional."
    },
    {
        "icon": "📜",
        "title": "Didukung Kebijakan Pemerintah",
        "desc": "SKB 7 Menteri 2026 menetapkan pedoman pemanfaatan teknologi digital di seluruh jalur pendidikan. Permendikbudristek No. 53/2023 mewajibkan perguruan tinggi menyediakan sistem pembelajaran interaktif."
    },
    {
        "icon": "📈",
        "title": "Kualitas Belajar Terukur",
        "desc": "Progres belajar setiap siswa tercatat otomatis — dari video yang ditonton, quiz yang dikerjakan, hingga sertifikat yang diraih. Guru & pengelola bisa pantau efektivitas pembelajaran secara real-time."
    },
    {
        "icon": "💡",
        "title": "Mencegah Learning Loss",
        "desc": "Pemerintah mengakui risiko penurunan capaian belajar akibat metode tidak terstruktur. EduGaeni memastikan pembelajaran tetap terstruktur dan berkelanjutan — dari materi, evaluasi, hingga sertifikasi."
    },
]

card_width = Inches(3.7)
card_height = Inches(2.0)
start_x = Inches(0.8)
start_y = Inches(2.85)
gap_x = Inches(0.25)
gap_y = Inches(0.2)

for i, kp in enumerate(key_points):
    col = i % 3
    row = i // 3
    x = start_x + col * (card_width + gap_x)
    y = start_y + row * (card_height + gap_y)

    # Card background
    card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, y, card_width, card_height)
    card.fill.solid()
    card.fill.fore_color.rgb = RGBColor(0x16, 0x21, 0x3A)
    card.line.color.rgb = RGBColor(0x2A, 0x3A, 0x55)
    card.line.width = Pt(1)

    # Icon
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.12), Inches(0.5), Inches(0.45))
    tf = txBox.text_frame
    p = tf.paragraphs[0]
    p.text = kp["icon"]
    p.font.size = Pt(22)

    # Title
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.5), card_width - Inches(0.4), Inches(0.4))
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = kp["title"]
    p.font.size = Pt(13)
    p.font.color.rgb = RGBColor(0x00, 0xD4, 0xAA)
    p.font.bold = True
    p.font.name = "Segoe UI"

    # Description
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.9), card_width - Inches(0.4), Inches(1.0))
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = kp["desc"]
    p.font.size = Pt(10)
    p.font.color.rgb = RGBColor(0xA0, 0xAE, 0xC0)
    p.font.name = "Segoe UI"
    p.line_spacing = Pt(14)

# === Bottom bar with sources ===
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
p.text = "Sumber:  SKB 7 Menteri 2026  •  Permendikbudristek No. 53/2023  •  APJII 2025 (229,4 Juta Pengguna Internet)  •  Kemenkopmk RI  •  Kemendikdasmen RI"
p.font.size = Pt(9)
p.font.color.rgb = RGBColor(0x50, 0x60, 0x78)
p.font.name = "Segoe UI"
p.alignment = PP_ALIGN.LEFT

# === Save ===
output_path = "/Users/gema_dev/Downloads/encore-lms/EduGaeni_Pitch_Slide1.pptx"
prs.save(output_path)
print(f"Slide saved to: {output_path}")
