#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SOURCE_URL="${1:-http://127.0.0.1:8000/}"
OUT_DIR="$ROOT_DIR/static-export-v2"
ZIP_PATH="$ROOT_DIR/tritoncrown-static-v2.zip"

echo "[1/4] Preparing clean static-export-v2 directory (leaving v1 static-export untouched) ..."
rm -rf "$OUT_DIR"
mkdir -p \
    "$OUT_DIR/themes/ripple/css" \
    "$OUT_DIR/themes/ripple/js" \
    "$OUT_DIR/themes/ripple/fonts"

RAW_HTML_FILE="$OUT_DIR/.raw.html"
echo "[2/4] Fetching rendered v2 landing page from $SOURCE_URL ..."
curl -fsSL "$SOURCE_URL" -o "$RAW_HTML_FILE"

cp "$ROOT_DIR/public/themes/ripple/css/landing-page.css" "$OUT_DIR/themes/ripple/css/"
cp "$ROOT_DIR/public/themes/ripple/js/gsap.min.js" \
   "$ROOT_DIR/public/themes/ripple/js/ScrollTrigger.min.js" \
   "$ROOT_DIR/public/themes/ripple/js/landing-page.js" \
   "$OUT_DIR/themes/ripple/js/"
cp "$ROOT_DIR/public/themes/ripple/fonts/"*.otf "$ROOT_DIR/public/themes/ripple/fonts/"*.ttf "$OUT_DIR/themes/ripple/fonts/"

if [ -s "$ROOT_DIR/public/favicon.ico" ]; then
    cp "$ROOT_DIR/public/favicon.ico" "$OUT_DIR/favicon.ico"
fi

echo "[3/4] Writing index.html, Cloudflare cache headers, and bundling referenced v2 assets ..."
export ROOT_DIR OUT_DIR ZIP_PATH RAW_HTML_FILE
python3 - <<'PYEOF'
import html as html_lib
import os
import pathlib
import re
import shutil
import sys
import zipfile

raw_html_file = pathlib.Path(os.environ["RAW_HTML_FILE"])
html = raw_html_file.read_text(encoding="utf-8")
raw_html_file.unlink()
root_dir = pathlib.Path(os.environ["ROOT_DIR"])
public_dir = root_dir / "public"
out_dir = pathlib.Path(os.environ["OUT_DIR"])
zip_path = pathlib.Path(os.environ["ZIP_PATH"])

# Strip local backend form action URLs and Laravel CSRF tokens for static Cloudflare Pages demo
html = re.sub(r'action="https?://[^"]+/(?:ldp/lead-submit|contact/send)"', 'action="#demo-submit"', html)
html = re.sub(r'action="/ldp/lead-submit"', 'action="#demo-submit"', html)
html = re.sub(r'\s*onsubmit="return false;"', '', html)
html = re.sub(r'<input[^>]*name="_token"[^>]*>\s*', '', html)

# Inject capture-phase static demo form handler so submitting forms on Cloudflare Pages
# validates input and shows a polished confirmation toast without calling a missing PHP endpoint.
demo_form_script = """
<script>
(function () {
    function showStaticToast(message, isError) {
        var existing = document.getElementById('tc-lead-toast');
        if (existing) existing.remove();
        var toast = document.createElement('div');
        toast.id = 'tc-lead-toast';
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        toast.style.cssText = [
            'position:fixed',
            'bottom:28px',
            'left:50%',
            'transform:translateX(-50%)',
            'z-index:99999',
            isError ? 'background:#7f1d1d' : 'background:linear-gradient(135deg,#8d1c1b,#c84c1d)',
            'color:#fff',
            'padding:12px 22px',
            'border-radius:999px',
            'font-family:var(--font-deck),sans-serif',
            'font-size:14px',
            'font-weight:500',
            'box-shadow:0 10px 30px rgba(0,0,0,0.28)',
            isError ? 'border:1px solid rgba(254,202,202,0.55)' : 'border:1px solid rgba(255,232,198,0.5)',
            'max-width:90vw',
            'text-align:center'
        ].join(';');
        document.body.appendChild(toast);
        setTimeout(function () { if (toast.parentNode) toast.remove(); }, 4000);
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.matches || !form.matches('.ldp-lead__form, .s14-footer__form, .ldp-quote-popup__form')) return;
        e.preventDefault();
        e.stopImmediatePropagation();

        if (typeof form.checkValidity === 'function' && !form.reportValidity()) return;

        var phoneInput = form.querySelector('input[name="phone"]');
        var normalizedPhone = phoneInput ? phoneInput.value.replace(/[\\s.\\-()]+/g, '').trim() : '';
        if (!/^(0|\\+84)(3|5|7|8|9|2)[0-9]{7,9}$/.test(normalizedPhone)) {
            showStaticToast('Số điện thoại không hợp lệ. Vui lòng kiểm tra lại.', true);
            if (phoneInput) phoneInput.focus();
            return;
        }

        var btn = form.querySelector('button[type="submit"]');
        var label = btn ? (btn.querySelector('span') || btn) : null;
        var origText = label ? label.textContent : '';
        if (btn) btn.disabled = true;
        if (label) label.textContent = 'ĐÃ GHI NHẬN ✓';

        showStaticToast('Cảm ơn Quý khách! Thông tin đăng ký tư vấn Triton Crown đã được ghi nhận.', false);
        form.reset();

        var popup = document.getElementById('ldp-quote-popup');
        if (popup && form.closest('#ldp-quote-popup')) {
            setTimeout(function () {
                popup.classList.remove('is-open');
                popup.setAttribute('aria-hidden', 'true');
            }, 900);
        }

        setTimeout(function () {
            if (label) label.textContent = origText;
            if (btn) btn.disabled = false;
        }, 2000);
    }, true);
})();
</script>
</body>"""

if "</body>" in html:
    html = html.replace("</body>", demo_form_script, 1)

# Sanity check: ensure no leftover localhost/127.0.0.1 URLs remain in exported HTML
leftover_local = re.findall(r'https?://(?:127\.0\.0\.1|localhost)[^\s"\'<>]*', html)
if leftover_local:
    print("WARNING: Found local URLs in HTML:", leftover_local, file=sys.stderr)

(out_dir / "index.html").write_text(html, encoding="utf-8")

# Collect all /themes/... and /storage/... assets referenced in HTML (including HTML-escaped JSON in data-*)
decoded_html = html_lib.unescape(html).replace('\\/', '/')
asset_paths = set(re.findall(r'/(?:themes|storage)/[^"\'\s)>?&,]+', decoded_html))

css_text = (out_dir / "themes/ripple/css/landing-page.css").read_text(encoding="utf-8")
for rel in re.findall(r'url\(([^)]+)\)', css_text):
    clean = rel.strip('"\' ').replace('\\ ', ' ')
    if clean.startswith('../'):
        asset_paths.add('/themes/ripple/' + clean[3:])

missing = []
for web_path in sorted(asset_paths):
    rel_path = web_path.lstrip('/')
    dst = out_dir / rel_path
    if not dst.exists():
        src = public_dir / rel_path
        if src.is_file():
            dst.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(src, dst)
        else:
            missing.append(web_path)

if missing:
    print("ERROR: Missing referenced assets:", missing, file=sys.stderr)
    sys.exit(1)

# Cloudflare Pages cache headers
(out_dir / "_headers").write_text(
"""/themes/*
  Cache-Control: public, max-age=31536000, immutable

/storage/*
  Cache-Control: public, max-age=31536000, immutable

/index.html
  Cache-Control: public, max-age=0, must-revalidate
""",
    encoding="utf-8",
)

# Zip archive for drag-and-drop Direct Upload on Cloudflare Pages
if zip_path.exists():
    zip_path.unlink()

file_count = 0
total_bytes = 0
max_file_size = 0
max_file_name = ""
with zipfile.ZipFile(zip_path, "w", compression=zipfile.ZIP_DEFLATED) as zf:
    for p in sorted(out_dir.rglob("*")):
        if p.is_file():
            rel = p.relative_to(out_dir)
            zf.write(p, rel)
            sz = p.stat().st_size
            file_count += 1
            total_bytes += sz
            if sz > max_file_size:
                max_file_size = sz
                max_file_name = str(rel)

print(f"Verified {len(asset_paths)} HTML/CSS asset references: 0 missing.")
print(f"Static v2 bundle ready: {file_count} files, {total_bytes / (1024*1024):.2f} MiB uncompressed (largest: {max_file_name} = {max_file_size / 1024:.1f} KiB).")
print(f"Zip ready: {zip_path.name} ({zip_path.stat().st_size / (1024*1024):.2f} MiB).")
PYEOF

echo "[4/4] Done -> $OUT_DIR & $ZIP_PATH"
