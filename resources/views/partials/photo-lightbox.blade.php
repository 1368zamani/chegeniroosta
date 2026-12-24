{{-- نمایش بزرگ تصویر با کلیک روی عنصر دارای data-photo-zoom --}}
<style>
.pz-overlay {
    display: none; position: fixed; inset: 0; z-index: 10000;
    background: rgba(6, 18, 13, .92); align-items: center; justify-content: center;
    padding: 1rem; animation: pz-fade .18s ease;
}
.pz-overlay.open { display: flex; }
@keyframes pz-fade { from { opacity: 0; } to { opacity: 1; } }
.pz-content {
    position: relative; max-width: 92vw; max-height: 92vh;
    display: flex; flex-direction: column; align-items: center;
}
.pz-image {
    max-width: 90vw; max-height: 80vh; object-fit: contain;
    border-radius: 14px; border: 3px solid rgba(255,255,255,.9);
    background: #fff; box-shadow: 0 20px 60px rgba(0,0,0,.55);
}
.pz-caption {
    margin-top: 12px; padding: 8px 20px; border-radius: 999px;
    background: rgba(255,255,255,.95); color: #0E2A1F;
    font-family: 'Vazirmatn', Tahoma, sans-serif; font-size: 14px; font-weight: 600;
    text-align: center;
}
.pz-caption:empty { display: none; }
.pz-close {
    position: absolute; top: -46px; left: 0; width: 40px; height: 40px;
    border: 0; border-radius: 50%; background: rgba(255,255,255,.16); color: #fff;
    font-size: 26px; line-height: 1; cursor: pointer; transition: background .15s;
}
.pz-close:hover { background: rgba(255,255,255,.32); }
[data-photo-zoom] { cursor: zoom-in; }
@media (max-width: 720px) {
    .pz-close { top: 8px; left: 8px; background: rgba(0,0,0,.5); }
    .pz-image { max-height: 70vh; }
}
</style>
<div class="pz-overlay" id="pzOverlay" role="dialog" aria-modal="true" aria-label="نمایش بزرگ تصویر">
    <div class="pz-content">
        <button type="button" class="pz-close" id="pzClose" aria-label="بستن">×</button>
        <img src="" alt="" class="pz-image" id="pzImage">
        <div class="pz-caption" id="pzCaption"></div>
    </div>
</div>
<script>
(function () {
    var overlay = document.getElementById('pzOverlay');
    if (!overlay) return;
    var img = document.getElementById('pzImage');
    var cap = document.getElementById('pzCaption');
    var prevOverflow = '';
    function open(src, caption) {
        img.src = src;
        img.alt = caption || '';
        cap.textContent = caption || '';
        prevOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        overlay.classList.add('open');
    }
    function close() {
        overlay.classList.remove('open');
        img.src = '';
        document.body.style.overflow = prevOverflow;
    }
    document.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target.closest('[data-photo-zoom]') : null;
        if (!t) return;
        e.preventDefault();
        open(t.getAttribute('data-photo-zoom'), t.getAttribute('data-photo-caption') || t.getAttribute('aria-label') || '');
    });
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    document.getElementById('pzClose').addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && overlay.classList.contains('open')) close(); });
})();
</script>
