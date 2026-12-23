# -*- coding: utf-8 -*-
import docx
from docx.shared import Inches, Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn
import re, os, sys

sys.stdout.reconfigure(encoding='utf-8')
print("--- KHỞI TẠO BÁO CÁO CHUYÊN ĐỀ PHP: SHOP NHẠC CỤ CÔNG THÁI HỌC ---")

doc = docx.Document()

# ==========================================
# CẤU HÌNH SECTION 1: CĂN LỀ & KHỔ GIẤY A4
# ==========================================
sec1 = doc.sections[0]
sec1.page_width = Cm(21.0)
sec1.page_height = Cm(29.7)
sec1.top_margin = Cm(2.0)
sec1.bottom_margin = Cm(2.0)
sec1.left_margin = Cm(3.0)
sec1.right_margin = Cm(2.0)

# Cấu hình Style Normal mặc định chuẩn học thuật
style_normal = doc.styles['Normal']
style_normal.font.name = 'Times New Roman'
style_normal.font.size = Pt(13)
style_normal.font.color.rgb = RGBColor(0, 0, 0)
style_normal.paragraph_format.line_spacing = 1.5
style_normal.paragraph_format.space_before = Pt(2)
style_normal.paragraph_format.space_after = Pt(4)
style_normal.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

# ==========================================
# CÁC HÀM TIỆN ÍCH ĐỊNH DẠNG
# ==========================================
def set_cell_background(cell, hex_color):
    shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{hex_color}"/>')
    cell._tc.get_or_add_tcPr().append(shd)

def set_cell_margins(cell, top=100, bottom=100, left=140, right=140):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = OxmlElement('w:tcMar')
    for m, val in [('top', top), ('bottom', bottom), ('left', left), ('right', right)]:
        node = OxmlElement(f'w:{m}')
        node.set(qn('w:w'), str(val))
        node.set(qn('w:type'), 'dxa')
        tcMar.append(node)
    tcPr.append(tcMar)

def set_table_borders(table, color="B0BEC5", sz="6"):
    tblPr = table._tbl.tblPr
    borders = parse_xml(f'''
        <w:tblBorders {nsdecls("w")}>
            <w:top w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:bottom w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:left w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:right w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:insideH w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:insideV w:val="single" w:sz="{sz}" w:space="0" w:color="{color}"/>
        </w:tblBorders>
    ''')
    tblPr.append(borders)

def add_page_number(run):
    fld1 = parse_xml(r'<w:fldChar %s w:fldCharType="begin"/>' % nsdecls('w'))
    instr = parse_xml(r'<w:instrText %s xml:space="preserve"> PAGE </w:instrText>' % nsdecls('w'))
    fld2 = parse_xml(r'<w:fldChar %s w:fldCharType="separate"/>' % nsdecls('w'))
    fld3 = parse_xml(r'<w:fldChar %s w:fldCharType="end"/>' % nsdecls('w'))
    run._r.append(fld1)
    run._r.append(instr)
    run._r.append(fld2)
    run._r.append(fld3)

def format_run(run, font_name="Times New Roman", size_pt=13, bold=False, italic=False, color_rgb=(0,0,0)):
    run.font.name = font_name
    run.font.size = Pt(size_pt)
    run.font.bold = bold
    run.font.italic = italic
    run.font.color.rgb = RGBColor(*color_rgb)

def add_p(doc, text="", bold=False, italic=False, size_pt=13, align=WD_ALIGN_PARAGRAPH.JUSTIFY, space_before=2, space_after=4, line_spacing=1.5, indent_cm=0.0):
    p = doc.add_paragraph()
    p.alignment = align
    p.paragraph_format.space_before = Pt(space_before)
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.line_spacing = line_spacing
    if indent_cm > 0:
        p.paragraph_format.first_line_indent = Cm(indent_cm)
    if text:
        run = p.add_run(text)
        format_run(run, size_pt=size_pt, bold=bold, italic=italic)
    return p

def add_heading_1(doc, text):
    return add_p(doc, text.upper(), bold=True, size_pt=16, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=16, space_after=8, line_spacing=1.2)

def add_heading_2(doc, text):
    return add_p(doc, text, bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=4, line_spacing=1.3)

def add_heading_3(doc, text):
    return add_p(doc, text, bold=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=8, space_after=3, line_spacing=1.3)

def add_heading_4(doc, text):
    return add_p(doc, text, bold=True, italic=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=2, line_spacing=1.3)

def add_bullet(doc, text):
    p = doc.add_paragraph(style='List Bullet')
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.line_spacing = 1.3
    p.paragraph_format.left_indent = Cm(1.27)
    if ':' in text and not text.startswith('http'):
        parts = text.split(':', 1)
        r1 = p.add_run(parts[0] + ':')
        format_run(r1, size_pt=13, bold=True)
        r2 = p.add_run(parts[1])
        format_run(r2, size_pt=13, bold=False)
    else:
        r = p.add_run(text)
        format_run(r, size_pt=13, bold=False)
    return p

def add_styled_table(doc, headers, rows, col_widths=None, center_cols=[]):
    tbl = doc.add_table(rows=len(rows)+1, cols=len(headers))
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(tbl, color="B0BEC5", sz="6")
    
    # Header
    hdr_cells = tbl.rows[0].cells
    for i, h in enumerate(headers):
        hdr_cells[i].text = h
        set_cell_background(hdr_cells[i], "E2E8F0")
        set_cell_margins(hdr_cells[i], top=120, bottom=120, left=140, right=140)
        p = hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(2)
        for r in p.runs:
            format_run(r, size_pt=11.5, bold=True)
            
    # Rows
    for r_idx, row_data in enumerate(rows):
        row_cells = tbl.rows[r_idx+1].cells
        bg_col = "F8FAFC" if r_idx % 2 == 1 else "FFFFFF"
        for c_idx, val in enumerate(row_data):
            row_cells[c_idx].text = str(val)
            if bg_col != "FFFFFF":
                set_cell_background(row_cells[c_idx], bg_col)
            set_cell_margins(row_cells[c_idx], top=80, bottom=80, left=120, right=120)
            p = row_cells[c_idx].paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if c_idx in center_cols else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(1)
            p.paragraph_format.space_after = Pt(1)
            for r in p.runs:
                format_run(r, size_pt=11, bold=False)
                
    # Column widths
    if col_widths:
        for r in tbl.rows:
            for c_idx, w in enumerate(col_widths):
                if c_idx < len(r.cells):
                    r.cells[c_idx].width = Cm(w)
                    
    add_p(doc, "", space_before=4, space_after=6)
    return tbl

# Đọc toàn bộ file existing_report.txt
with open('existing_report.txt', 'r', encoding='utf-8') as f:
    raw_lines = [l.rstrip() for l in f]

# ==========================================
# 1. TRANG BÌA NGOÀI (Cover Page)
# ==========================================
add_p(doc, "TRƯỜNG CAO ĐẲNG CÔNG NGHỆ THÔNG TIN TP.HCM", bold=True, size_pt=16, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=20, space_after=4)
add_p(doc, "KHOA CÔNG NGHỆ THÔNG TIN – ĐIỆN TỬ", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=8)
add_p(doc, "---***---", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=28)

add_p(doc, "BÁO CÁO ĐỒ ÁN: CHUYÊN ĐỀ PHP", bold=True, size_pt=16, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=16, space_after=16)

add_p(doc, "ĐỀ TÀI:", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=10, space_after=6)
add_p(doc, "XÂY DỰNG HỆ THỐNG THƯƠNG MẠI ĐIỆN TỬ NHẠC CỤ CÔNG THÁI HỌC VÀ PHỤ KIỆN CHUYÊN DỤNG\n(ERGONOMIC MUSICAL INSTRUMENTS STORE)", bold=True, size_pt=18, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=36, line_spacing=1.3)

add_p(doc, "Chuyên ngành: Lập trình Web & Ứng dụng", italic=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=48)

# Thông tin sinh viên & giảng viên
meta_p = add_p(doc, "", space_before=20, space_after=60)
meta_lines = [
    ("Giáo viên hướng dẫn:", "KS. Huỳnh Luân"),
    ("Sinh viên thực hiện:", "[Họ và tên sinh viên]"),
    ("Mã số sinh viên:", "[Mã số sinh viên]"),
    ("Lớp:", "[Lớp học - CD23/...]"),
    ("Khóa:", "2023 - 2026")
]
tbl_cover = doc.add_table(rows=len(meta_lines), cols=2)
tbl_cover.alignment = WD_TABLE_ALIGNMENT.CENTER
for r_idx, (k, v) in enumerate(meta_lines):
    c0 = tbl_cover.rows[r_idx].cells[0]
    c1 = tbl_cover.rows[r_idx].cells[1]
    c0.width = Cm(6.5)
    c1.width = Cm(8.5)
    c0.text = k
    c1.text = v
    p0 = c0.paragraphs[0]
    p1 = c1.paragraphs[0]
    p0.alignment = WD_ALIGN_PARAGRAPH.LEFT
    p1.alignment = WD_ALIGN_PARAGRAPH.LEFT
    p0.paragraph_format.space_before = Pt(2)
    p0.paragraph_format.space_after = Pt(2)
    p1.paragraph_format.space_before = Pt(2)
    p1.paragraph_format.space_after = Pt(2)
    format_run(p0.runs[0], bold=True, size_pt=13)
    format_run(p1.runs[0], bold=False, size_pt=13)

add_p(doc, "TP. Hồ Chí Minh, năm 2024", bold=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=60, space_after=0)
doc.add_page_break()

# ==========================================
# 2. TRANG BÌA LÓT (Inner Cover Page)
# ==========================================
add_p(doc, "TRƯỜNG CAO ĐẲNG CÔNG NGHỆ THÔNG TIN TP.HCM", bold=True, size_pt=16, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=20, space_after=4)
add_p(doc, "KHOA CÔNG NGHỆ THÔNG TIN – ĐIỆN TỬ", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=8)
add_p(doc, "---***---", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=28)
add_p(doc, "BÁO CÁO ĐỒ ÁN: CHUYÊN ĐỀ PHP", bold=True, size_pt=16, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=16, space_after=16)
add_p(doc, "ĐỀ TÀI:", bold=True, size_pt=14, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=10, space_after=6)
add_p(doc, "XÂY DỰNG HỆ THỐNG THƯƠNG MẠI ĐIỆN TỬ NHẠC CỤ CÔNG THÁI HỌC VÀ PHỤ KIỆN CHUYÊN DỤNG\n(ERGONOMIC MUSICAL INSTRUMENTS STORE)", bold=True, size_pt=18, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=36, line_spacing=1.3)
add_p(doc, "Chuyên ngành: Lập trình Web & Ứng dụng", italic=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=48)

tbl_cover2 = doc.add_table(rows=len(meta_lines), cols=2)
tbl_cover2.alignment = WD_TABLE_ALIGNMENT.CENTER
for r_idx, (k, v) in enumerate(meta_lines):
    c0 = tbl_cover2.rows[r_idx].cells[0]
    c1 = tbl_cover2.rows[r_idx].cells[1]
    c0.width = Cm(6.5)
    c1.width = Cm(8.5)
    c0.text = k
    c1.text = v
    p0 = c0.paragraphs[0]
    p1 = c1.paragraphs[0]
    p0.alignment = WD_ALIGN_PARAGRAPH.LEFT
    p1.alignment = WD_ALIGN_PARAGRAPH.LEFT
    p0.paragraph_format.space_before = Pt(2)
    p0.paragraph_format.space_after = Pt(2)
    p1.paragraph_format.space_before = Pt(2)
    p1.paragraph_format.space_after = Pt(2)
    format_run(p0.runs[0], bold=True, size_pt=13)
    format_run(p1.runs[0], bold=False, size_pt=13)

add_p(doc, "TP. Hồ Chí Minh, năm 2024", bold=True, size_pt=13, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=60, space_after=0)
doc.add_page_break()

# ==========================================
# 3. TRANG MỞ ĐẦU
# ==========================================
add_heading_1(doc, "MỞ ĐẦU")
for i in range(27, 39):
    line = raw_lines[i].strip()
    if line.startswith('• '):
        add_bullet(doc, line[2:])
    elif line:
        add_p(doc, line, indent_cm=1.27)
doc.add_page_break()

# ==========================================
# 4. TRANG LỜI CẢM ƠN
# ==========================================
add_heading_1(doc, "LỜI CẢM ƠN")
for i in range(40, 48):
    line = raw_lines[i].strip()
    if line == 'TP. Hồ Chí Minh, năm 2024':
        add_p(doc, line, italic=True, align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=16, space_after=2)
    elif line in ['Sinh viên thực hiện', '[Ký và ghi rõ họ tên]']:
        add_p(doc, line, bold=(line=='Sinh viên thực hiện'), align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=2, space_after=2)
    elif line:
        add_p(doc, line, indent_cm=1.27)
doc.add_page_break()

# ==========================================
# 5. TRANG NHẬN XÉT CỦA GIẢNG VIÊN HƯỚNG DẪN
# ==========================================
add_heading_1(doc, "NHẬN XÉT CỦA GIẢNG VIÊN HƯỚNG DẪN")
add_p(doc, "1. Kết cấu, phương pháp trình bày của đồ án:", bold=True, space_before=6, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=6)

add_p(doc, "2. Cơ sở lý luận và nền tảng công nghệ áp dụng:", bold=True, space_before=6, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=6)

add_p(doc, "3. Tính thực tiễn và khả năng ứng dụng của đồ án:", bold=True, space_before=6, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=6)

add_p(doc, "4. Các hướng nghiên cứu của đồ án có thể tiếp tục phát triển cao hơn:", bold=True, space_before=6, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=2)
add_p(doc, "." * 115, space_before=0, space_after=6)

add_p(doc, "5. Kết quả đánh giá:", bold=True, space_before=6, space_after=4)
add_p(doc, "• Điểm số bằng số: .......................................   Điểm bằng chữ: .....................................................", space_before=2, space_after=4)
add_p(doc, "• Mức độ đánh giá:     ☐ Đạt                                            ☐ Không đạt", space_before=2, space_after=16)

add_p(doc, "TP. Hồ Chí Minh, ngày ..... tháng ..... năm 2024", italic=True, align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=12, space_after=2)
add_p(doc, "Giảng viên hướng dẫn", bold=True, align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=2, space_after=40)
add_p(doc, "KS. Huỳnh Luân", bold=True, align=WD_ALIGN_PARAGRAPH.RIGHT, space_before=0, space_after=0)
doc.add_page_break()

# ==========================================
# 6. TRANG MỤC LỤC TỰ ĐỘNG (Detailed Table)
# ==========================================
add_heading_1(doc, "MỤC LỤC")
toc_data = []
# Parse TOC lines from raw_lines 70 to 173
i = 70
while i < 173:
    title = raw_lines[i].strip()
    page = raw_lines[i+1].strip() if i+1 < len(raw_lines) else ""
    if title:
        toc_data.append([title, page])
    i += 2

add_styled_table(doc, ["Nội dung đề mục", "Trang"], toc_data, col_widths=[14.0, 2.0], center_cols=[1])
doc.add_page_break()

# ==========================================
# 7. DANH MỤC HÌNH ẢNH VÀ SƠ ĐỒ
# ==========================================
add_heading_1(doc, "DANH MỤC HÌNH ẢNH VÀ SƠ ĐỒ")
fig_data = []
i = 178
while i < 231:
    code_f = raw_lines[i].strip()
    name_f = raw_lines[i+1].strip() if i+1 < len(raw_lines) else ""
    page_f = raw_lines[i+2].strip() if i+2 < len(raw_lines) else ""
    if code_f:
        fig_data.append([code_f, name_f, page_f])
    i += 3

add_styled_table(doc, ["Ký hiệu hình", "Tên hình ảnh / sơ đồ minh họa", "Trang"], fig_data, col_widths=[2.8, 11.2, 2.0], center_cols=[0, 2])
doc.add_page_break()

# ==========================================
# 8. DANH MỤC BẢNG BIỂU
# ==========================================
add_heading_1(doc, "DANH MỤC BẢNG BIỂU")
tbl_data = []
i = 236
while i < 283:
    code_t = raw_lines[i].strip()
    name_t = raw_lines[i+1].strip() if i+1 < len(raw_lines) else ""
    page_t = raw_lines[i+2].strip() if i+2 < len(raw_lines) else ""
    if code_t:
        tbl_data.append([code_t, name_t, page_t])
    i += 3

add_styled_table(doc, ["Ký hiệu bảng", "Tên bảng biểu", "Trang"], tbl_data, col_widths=[2.8, 11.2, 2.0], center_cols=[0, 2])
doc.add_page_break()

# ==========================================
# 9. KÍ HIỆU CÁC CỤM TỪ VIẾT TẮT
# ==========================================
add_heading_1(doc, "KÍ HIỆU CÁC CỤM TỪ VIẾT TẮT")
abbr_data = []
i = 287
while i < 338:
    short_w = raw_lines[i].strip()
    eng_w = raw_lines[i+1].strip() if i+1 < len(raw_lines) else ""
    vn_w = raw_lines[i+2].strip() if i+2 < len(raw_lines) else ""
    if short_w:
        abbr_data.append([short_w, eng_w, vn_w])
    i += 3

add_styled_table(doc, ["Cụm từ viết tắt", "Tên tiếng Anh đầy đủ", "Giải nghĩa tiếng Việt"], abbr_data, col_widths=[3.0, 5.5, 7.5], center_cols=[0])
doc.add_page_break()

# ==========================================
# SECTION 2: BẮT ĐẦU NỘI DUNG TỪ CHƯƠNG 1
# ĐÁNH SỐ TRANG & HEADER / FOOTER
# ==========================================
sec2 = doc.add_section()
sec2.page_width = Cm(21.0)
sec2.page_height = Cm(29.7)
sec2.top_margin = Cm(2.0)
sec2.bottom_margin = Cm(2.0)
sec2.left_margin = Cm(3.0)
sec2.right_margin = Cm(2.0)

# Unlink Header/Footer
sec2.header.is_linked_to_previous = False
sec2.footer.is_linked_to_previous = False

# Header: Canh trái tên đề tài, Canh phải tên GVHD
hdr_p = sec2.header.paragraphs[0]
hdr_p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
r_hdr_left = hdr_p.add_run("Báo cáo Chuyên đề PHP - Hệ Thống Nhạc Cụ Công Thái Học\t\t")
format_run(r_hdr_left, size_pt=9.5, italic=True, color_rgb=(100, 116, 139))
r_hdr_right = hdr_p.add_run("GVHD: KS. Huỳnh Luân")
format_run(r_hdr_right, size_pt=9.5, italic=True, color_rgb=(100, 116, 139))

# Footer: Canh trái tên nhóm SV, Canh phải số trang tự động
ftr_p = sec2.footer.paragraphs[0]
ftr_p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
r_ftr_left = ftr_p.add_run("SVTH: Nhóm sinh viên thực hiện\t\tTrang ")
format_run(r_ftr_left, size_pt=10, italic=False, color_rgb=(71, 85, 105))
add_page_number(ftr_p.add_run())

print("Bắt đầu xử lý nội dung 4 Chương và Phụ lục...")

# ==========================================
# XỬ LÝ NỘI DUNG CÁC CHƯƠNG TỪ LINE 339 ĐẾN LINE 950
# ==========================================
idx = 339
while idx < 950:
    line = raw_lines[idx].strip()
    
    # 1. Bỏ qua các dòng trống
    if not line:
        idx += 1
        continue
        
    # 2. Tiêu đề Chương
    if line.startswith("CHƯƠNG "):
        if idx > 339:
            doc.add_page_break()
        add_heading_1(doc, line)
        idx += 1
        continue
        
    # 3. Tiêu đề Mục lớn (1.1, 2.1, 3.1...)
    if re.match(r'^[1-4]\.\d+\.\s+', line):
        add_heading_2(doc, line)
        idx += 1
        continue
        
    # 4. Tiêu đề Tiểu mục (1.1.1, 2.1.1...)
    if re.match(r'^[1-4]\.\d+\.\d+\.\s+', line):
        add_heading_3(doc, line)
        idx += 1
        continue
        
    # 5. Tiêu đề Tiểu mục cấp 4 (1.1.1.1...)
    if re.match(r'^[1-4]\.\d+\.\d+\.\d+\.\s+', line):
        add_heading_4(doc, line)
        idx += 1
        continue
        
    # 6. Xử lý Bảng phân tích cơ cấu 100 sản phẩm (tại dòng 404)
    if "Bảng phân tích cơ cấu và tỷ trọng danh mục 100 sản phẩm" in line:
        add_p(doc, line, bold=True, italic=True, space_before=8, space_after=4)
        headers = [raw_lines[idx+1], raw_lines[idx+2], raw_lines[idx+3], raw_lines[idx+4], raw_lines[idx+5], raw_lines[idx+6]]
        r1 = [raw_lines[idx+7], raw_lines[idx+8], raw_lines[idx+9], raw_lines[idx+10], raw_lines[idx+11], raw_lines[idx+12]]
        r2 = [raw_lines[idx+13], raw_lines[idx+14], raw_lines[idx+15], raw_lines[idx+16], raw_lines[idx+17], raw_lines[idx+18]]
        r3 = [raw_lines[idx+19], raw_lines[idx+20], raw_lines[idx+21], raw_lines[idx+22], raw_lines[idx+23], raw_lines[idx+24]]
        add_styled_table(doc, headers, [r1, r2, r3], col_widths=[2.8, 3.2, 1.6, 1.6, 3.4, 3.4], center_cols=[1, 2, 3])
        idx += 25
        continue
        
    # 7. Xử lý Bullet point
    if line.startswith('• ') or line.startswith('- '):
        add_bullet(doc, line[2:])
        idx += 1
        continue
        
    # 8. Đoạn văn thông thường
    add_p(doc, line, indent_cm=1.27)
    idx += 1

# ==========================================
# XỬ LÝ KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN
# ==========================================
doc.add_page_break()
add_heading_1(doc, "KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN")
idx = 951
while idx < 963:
    line = raw_lines[idx].strip()
    if line.startswith('• '):
        add_bullet(doc, line[2:])
    elif line:
        add_p(doc, line, indent_cm=1.27)
    idx += 1

# ==========================================
# XỬ LÝ PHỤ LỤC
# ==========================================
doc.add_page_break()
add_heading_1(doc, "PHỤ LỤC")

# Phụ lục A
add_heading_2(doc, raw_lines[964])
# Bảng A.1
add_p(doc, raw_lines[965], bold=True, italic=True, space_before=6, space_after=3)
hdr_a1 = [raw_lines[966], raw_lines[967], raw_lines[968], raw_lines[969]]
rows_a1 = []
curr = 970
while curr < 994:
    rows_a1.append([raw_lines[curr], raw_lines[curr+1], raw_lines[curr+2], raw_lines[curr+3]])
    curr += 4
add_styled_table(doc, hdr_a1, rows_a1, col_widths=[3.0, 3.5, 3.5, 6.0], center_cols=[1, 2])

# Bảng A.2
add_p(doc, raw_lines[994], bold=True, italic=True, space_before=6, space_after=3)
hdr_a2 = [raw_lines[995], raw_lines[996], raw_lines[997], raw_lines[998]]
rows_a2 = []
curr = 999
while curr < 1031:
    rows_a2.append([raw_lines[curr], raw_lines[curr+1], raw_lines[curr+2], raw_lines[curr+3]])
    curr += 4
add_styled_table(doc, hdr_a2, rows_a2, col_widths=[3.0, 3.5, 3.5, 6.0], center_cols=[1, 2])

# Bảng A.3
add_p(doc, raw_lines[1031], bold=True, italic=True, space_before=6, space_after=3)
hdr_a3 = [raw_lines[1032], raw_lines[1033], raw_lines[1034], raw_lines[1035]]
rows_a3 = []
curr = 1036
while curr < 1076:
    rows_a3.append([raw_lines[curr], raw_lines[curr+1], raw_lines[curr+2], raw_lines[curr+3]])
    curr += 4
add_styled_table(doc, hdr_a3, rows_a3, col_widths=[3.0, 3.5, 3.5, 6.0], center_cols=[1, 2])

# Phụ lục B
doc.add_page_break()
add_heading_2(doc, raw_lines[1076])
add_p(doc, raw_lines[1077], italic=True, space_before=2, space_after=4)
hdr_b = [raw_lines[1078], raw_lines[1079], raw_lines[1080]]
rows_b = []
curr = 1081
while curr < 1117:
    rows_b.append([raw_lines[curr], raw_lines[curr+1], raw_lines[curr+2]])
    curr += 3
add_styled_table(doc, hdr_b, rows_b, col_widths=[5.5, 8.5, 2.0], center_cols=[2])

# Phụ lục C: BẢNG TỔNG HỢP CHI TIẾT 100 SẢN PHẨM NHẠC CỤ CÔNG THÁI HỌC
doc.add_page_break()
add_heading_2(doc, raw_lines[1117])
add_p(doc, raw_lines[1118], italic=True, space_before=2, space_after=4)
hdr_c = [raw_lines[1119], raw_lines[1120], raw_lines[1121], raw_lines[1122], raw_lines[1123], raw_lines[1124], raw_lines[1125], raw_lines[1126]]
rows_c = []
curr = 1127
while curr < 1927:
    rows_c.append([raw_lines[curr], raw_lines[curr+1], raw_lines[curr+2], raw_lines[curr+3], raw_lines[curr+4], raw_lines[curr+5], raw_lines[curr+6], raw_lines[curr+7]])
    curr += 8
add_styled_table(doc, hdr_c, rows_c, col_widths=[1.0, 4.5, 2.0, 1.8, 2.2, 1.0, 2.5, 1.0], center_cols=[0, 2, 3, 4, 5, 7])

# ==========================================
# DANH MỤC TÀI LIỆU THAM KHẢO
# ==========================================
doc.add_page_break()
add_heading_1(doc, "DANH MỤC TÀI LIỆU THAM KHẢO")
idx = 1928
while idx < len(raw_lines):
    line = raw_lines[idx].strip()
    if line in ["Tiếng Việt:", "Tiếng Anh:"]:
        add_p(doc, line, bold=True, space_before=8, space_after=3)
    elif line.startswith('• '):
        add_bullet(doc, line[2:])
    elif line:
        add_p(doc, line, indent_cm=1.27)
    idx += 1

# ==========================================
# LƯU FILE BÁO CÁO
# ==========================================
out_file1 = "Bao_Cao_Chuyen_De_PHP_Shop_Nhac_Cu_Ergonomic.docx"
out_file2 = "Bao_Cao_Do_An_Ergonomic_Musical_Instruments.docx"

doc.save(out_file1)
doc.save(out_file2)

print(f"XUẤT BÁO CÁO THÀNH CÔNG:")
print(f"1. {out_file1} (Kích thước: {os.path.getsize(out_file1)} bytes)")
print(f"2. {out_file2} (Kích thước: {os.path.getsize(out_file2)} bytes)")
