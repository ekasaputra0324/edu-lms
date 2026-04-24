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
left_bar.fill.fore_color.rgb = RGBColor(0x00, 0x91, 0xFF)  # Blue corporate accent
left_bar.line.fill.background()

top_line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.08), Inches(0), Inches(13.253), Inches(0.04))
top_line.fill.solid()
top_line.fill.fore_color.rgb = RGBColor(0x00, 0x91, 0xFF)
top_line.line.fill.background()

# === Section Label ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(0.45), Inches(6), Inches(0.4))
tf = txBox.text_frame
p = tf.paragraphs[0]
p.text = "CORPORATE SOLUTION  |  EduGaeni LMS"
p.font.size = Pt(11)
p.font.color.rgb = RGBColor(0x00, 0x91, 0xFF)
p.font.bold = True
p.font.name = "Segoe UI"

# === Main Title ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.0), Inches(11.5), Inches(1.0))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Efisiensi & Ketepatan untuk Perusahaan Anda"
p.font.size = Pt(40)
p.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
p.font.bold = True
p.font.name = "Segoe UI"

# === Subtitle ===
txBox = slide.shapes.add_textbox(Inches(0.8), Inches(1.9), Inches(11.5), Inches(0.7))
tf = txBox.text_frame
tf.word_wrap = True
p = tf.paragraphs[0]
p.text = "Perusahaan butuh pelatihan karyawan yang hemat biaya, terukur hasilnya, dan tepat sasaran"
p.font.size = Pt(16)
p.font.color.rgb = RGBColor(0xA0, 0xAE, 0xC0)
p.font.name = "Segoe UI"

# ============================================================
# KEY POINTS — Corporate: Efisiensi & Ketepatan
# ============================================================
key_points = [
    {
        "icon": "💰",
        "title": "Pangkas Biaya Pelatihan Drastis",
        "desc": "Perusahaan menghabiskan rata-rata Rp 15-20 juta/karyawan/tahun untuk training konvensional (sewa hotel, transportasi, konsumsi, trainer). Dengan EduGaeni, satu materi bisa dipakai ribuan karyawan — tanpa biaya tambahan.",
        "stat": "IBM hemat $200 juta setelah beralih ke e-learning"
    },
    {
        "icon": "⏱️",
        "title": "Hemat Waktu, Tanpa Ganggu Operasional",
        "desc": "Karyawan tidak perlu meninggalkan meja kerja berhari-hari. Belajar bisa dilakukan di sela jam kerja, di perjalanan, atau di rumah — kapan saja, dari mana saja lewat HP atau laptop.",
        "stat": "Pelatihan fleksibel, produktivitas tetap jalan"
    },
    {
        "icon": "🎯",
        "title": "Hasil Pelatihan Terukur & Tepat Sasaran",
        "desc": "Setiap karyawan punya data progres: video yang ditonton, quiz yang dikerjakan, nilai yang dicapai. HR & manajemen bisa langsung tahu siapa yang kompeten dan siapa yang butuh bimbingan.",
        "stat": "Setiap klik & nilai jadi data yang actionable"
    },
    {
        "icon": "📋",
        "title": "Penuhi Kewajiban Hukum Perusahaan",
        "desc": "UU No. 13/2003 tentang Ketenagakerjaan & PP No. 31/2006 mewajibkan perusahaan menyediakan pelatihan kerja bagi karyawan. EduGaeni menjadi solusi yang efisien untuk memenuhi kewajiban ini.",
        "stat": "Compliance terpenuhi, bukti pelatihan terdokumentasi"
    },
    {
        "icon": "📈",
        "title": "Tingkatkan Retensi & Kualitas SDM",
        "desc": "Riset Gallup (2023): karyawan dengan akses pelatihan digital punya kepuasan karier 2,3x lebih tinggi. Karyawan yang terus berkembang cenderung loyal & produktif — mengurangi biaya turnover.",
        "stat": "Retensi informasi 25-60% lebih tinggi vs offline"
    },
    {
        "icon": "🏢",
        "title": "Skalabel untuk Semua Ukuran Perusahaan",
        "desc": "Mau 50 atau 5.000 karyawan — semua bisa dilatih dengan standar kualitas yang sama. Cocok untuk perusahaan multi-cabang yang butuh pelatihan seragam tanpa kirim trainer ke setiap lokasi.",
        "stat": "93% perusahaan global berencana adopsi e-learning"
    },
]

card_width = Inches(3.7)
card_height = Inches(2.15)
start_x = Inches(0.8)
start_y = Inches(2.75)
gap_x = Inches(0.25)
gap_y = Inches(0.15)

for i, kp in enumerate(key_points):
    col = i % 3
    row = i // 3
    x = start_x + col * (card_width + gap_x)
    y = start_y + row * (card_height + gap_y)

    # Card background
    card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, x, y, card_width, card_height)
    card.fill.solid()
    card.fill.fore_color.rgb = RGBColor(0x16, 0x21, 0x3A)
    card.line.color.rgb = RGBColor(0x1E, 0x3A, 0x5F)
    card.line.width = Pt(1)

    # Icon
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.1), Inches(0.5), Inches(0.45))
    tf = txBox.text_frame
    p = tf.paragraphs[0]
    p.text = kp["icon"]
    p.font.size = Pt(22)

    # Title
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.48), card_width - Inches(0.4), Inches(0.4))
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = kp["title"]
    p.font.size = Pt(13)
    p.font.color.rgb = RGBColor(0x00, 0x91, 0xFF)
    p.font.bold = True
    p.font.name = "Segoe UI"

    # Description
    txBox = slide.shapes.add_textbox(x + Inches(0.2), y + Inches(0.85), card_width - Inches(0.4), Inches(0.85))
    tf = txBox.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    p.text = kp["desc"]
    p.font.size = Pt(9.5)
    p.font.color.rgb = RGBColor(0xA0, 0xAE, 0xC0)
    p.font.name = "Segoe UI"
    p.line_spacing = Pt(13)

    # Stat highlight
    stat_bar = slide.shapes.add_shape(
        MSO_SHAPE.ROUNDED_RECTANGLE,
        x + Inches(0.15), y + card_height - Inches(0.35),
        card_width - Inches(0.3), Inches(0.25)
    )
    stat_bar.fill.solid()
    stat_bar.fill.fore_color.rgb = RGBColor(0x0D, 0x1A, 0x30)
    stat_bar.line.fill.background()

    txBox = slide.shapes.add_textbox(x + Inches(0.25), y + card_height - Inches(0.35), card_width - Inches(0.5), Inches(0.25))
    tf = txBox.text_frame
    tf.vertical_anchor = MSO_ANCHOR.MIDDLE
    p = tf.paragraphs[0]
    p.text = kp["stat"]
    p.font.size = Pt(8)
    p.font.color.rgb = RGBColor(0x00, 0x91, 0xFF)
    p.font.bold = True
    p.font.name = "Segoe UI"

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
p.text = "Sumber:  UU No. 13/2003 Ketenagakerjaan  •  PP No. 31/2006  •  IBM Corporate Training Report  •  Gallup 2023  •  DemandSage eLearning Statistics 2026"
p.font.size = Pt(9)
p.font.color.rgb = RGBColor(0x50, 0x60, 0x78)
p.font.name = "Segoe UI"
p.alignment = PP_ALIGN.LEFT

# === Save ===
output_path = "/Users/gema_dev/Downloads/encore-lms/EduGaeni_Corporate_Pitch.pptx"
prs.save(output_path)
print(f"Slide saved to: {output_path}")
