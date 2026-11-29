#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SOURCE_URL="${1:-http://127.0.0.1/}"
OUT_DIR="$ROOT_DIR/static-export"
ZIP_PATH="$ROOT_DIR/tritoncrown-static.zip"

echo "[1/4] Preparing clean static-export directory ..."
rm -rf "$OUT_DIR"
mkdir -p \
    "$OUT_DIR/themes/ripple/css" \
    "$OUT_DIR/themes/ripple/js" \
    "$OUT_DIR/themes/ripple/fonts" \
    "$OUT_DIR/themes/ripple/images"

RAW_HTML_FILE="$OUT_DIR/.raw.html"
echo "[2/4] Fetching rendered landing page from $SOURCE_URL ..."
curl -fsSL "$SOURCE_URL" -o "$RAW_HTML_FILE"

cp "$ROOT_DIR/public/themes/ripple/css/landing-page.css" "$OUT_DIR/themes/ripple/css/"
cp "$ROOT_DIR/public/themes/ripple/js/gsap.min.js" \
   "$ROOT_DIR/public/themes/ripple/js/ScrollTrigger.min.js" \
   "$ROOT_DIR/public/themes/ripple/js/landing-page.js" \
   "$OUT_DIR/themes/ripple/js/"
cp "$ROOT_DIR/public/themes/ripple/fonts/"*.otf "$ROOT_DIR/public/themes/ripple/fonts/"*.ttf "$OUT_DIR/themes/ripple/fonts/"
cp -a "$ROOT_DIR/public/themes/ripple/images/landing" "$OUT_DIR/themes/ripple/images/"

if [ -s "$ROOT_DIR/public/favicon.ico" ]; then
    cp "$ROOT_DIR/public/favicon.ico" "$OUT_DIR/favicon.ico"
fi

echo "[3/4] Writing index.html, cache configs, and bundling assets ..."
export ROOT_DIR OUT_DIR ZIP_PATH RAW_HTML_FILE
python3 - <<'PYEOF'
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

# Strip local backend action URL, inline return false, and stale CSRF tokens from forms
html = re.sub(r'action="https?://[^"]+/contact/send"', 'action="#"', html)
html = re.sub(r'\s*onsubmit="return false;"', '', html)
html = re.sub(r'<input[^>]*name="_token"[^>]*>\s*', '', html)

# Add static demo form feedback script so submitting forms gives clear UX feedback
demo_form_script = """
<script>
(function () {
    function showToast(message) {
        var existing = document.getElementById('tc-static-toast');
        if (existing) existing.remove();
        var toast = document.createElement('div');
        toast.id = 'tc-static-toast';
        toast.textContent = message;
        toast.style.cssText = 'position:fixed;bottom:28px;left:50%;transform:translateX(-50%);z-index:99999;background:linear-gradient(135deg,#8d1c1b,#c84c1d);color:#fff;padding:12px 22px;border-radius:999px;font-family:var(--font-deck),sans-serif;font-size:14px;font-weight:500;box-shadow:0 10px 30px rgba(0,0,0,0.28);border:1px solid rgba(255,232,198,0.45);max-width:90vw;text-align:center;';
        document.body.appendChild(toast);
        setTimeout(function () { if (toast.parentNode) toast.remove(); }, 3500);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.s5-lead__form, .s14-footer__form, .ldp-quote-popup__form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;
                var btn = form.querySelector('button[type="submit"]');
                var label = btn ? (btn.querySelector('span') || btn) : null;
                var origText = label ? label.textContent : '';
                if (btn) btn.disabled = true;
                if (label) label.textContent = 'ĐÃ GHI NHẬN ✓';
                showToast('Cảm ơn Quý khách! Thông tin đăng ký Triton Crown đã được ghi nhận.');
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
            });
        });
    });
})();
</script>
</body>"""

if "</body>" in html:
    html = html.replace("</body>", demo_form_script, 1)

(out_dir / "index.html").write_text(html, encoding="utf-8")

# Copy any extra /themes/... or /storage/... files referenced directly in HTML (e.g. uploaded Theme Options media)
asset_paths = set(re.findall(r'/(?:themes|storage)/[^"\'\s)>?]+', html))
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

# Cloudflare Pages / Netlify cache headers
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

# Vercel cache headers
(out_dir / "vercel.json").write_text(
"""{
  "cleanUrls": true,
  "headers": [
    {
      "source": "/themes/(.*)",
      "headers": [
        { "key": "Cache-Control", "value": "public, max-age=31536000, immutable" }
      ]
    },
    {
      "source": "/storage/(.*)",
      "headers": [
        { "key": "Cache-Control", "value": "public, max-age=31536000, immutable" }
      ]
    },
    {
      "source": "/",
      "headers": [
        { "key": "Cache-Control", "value": "public, max-age=0, must-revalidate" }
      ]
    },
    {
      "source": "/index.html",
      "headers": [
        { "key": "Cache-Control", "value": "public, max-age=0, must-revalidate" }
      ]
    }
  ]
}
""",
    encoding="utf-8",
)

# Zip archive for drag-and-drop Direct Upload on Cloudflare Pages
if zip_path.exists():
    zip_path.unlink()

file_count = 0
total_bytes = 0
max_file_size = 0
with zipfile.ZipFile(zip_path, "w", compression=zipfile.ZIP_DEFLATED) as zf:
    for p in sorted(out_dir.rglob("*")):
        if p.is_file():
            rel = p.relative_to(out_dir)
            zf.write(p, rel)
            sz = p.stat().st_size
            file_count += 1
            total_bytes += sz
            max_file_size = max(max_file_size, sz)

print(f"Verified {len(asset_paths)} HTML/CSS asset references: 0 missing.")
print(f"Static bundle ready: {file_count} files, {total_bytes / (1024*1024):.2f} MiB uncompressed (largest file: {max_file_size / 1024:.1f} KiB).")
print(f"Zip ready: {zip_path.name} ({zip_path.stat().st_size / (1024*1024):.2f} MiB).")
PYEOF

echo "[4/4] Done -> $OUT_DIR & $ZIP_PATH"
