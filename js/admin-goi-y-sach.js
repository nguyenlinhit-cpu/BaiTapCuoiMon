const oTenSach = document.getElementById('tenSach');
const danhSachGoiY = document.getElementById('goiYTenSach');
const formLoc = oTenSach.form;
let henGio;
let yeuCau;
let viTri = -1;

oTenSach.setAttribute('role', 'combobox');
oTenSach.setAttribute('aria-autocomplete', 'list');
oTenSach.setAttribute('aria-controls', danhSachGoiY.id);
oTenSach.setAttribute('aria-expanded', 'false');

function dongGoiY() {
    clearTimeout(henGio);
    yeuCau?.abort();
    yeuCau = null;
    danhSachGoiY.hidden = true;
    danhSachGoiY.replaceChildren();
    oTenSach.setAttribute('aria-expanded', 'false');
    oTenSach.removeAttribute('aria-activedescendant');
    viTri = -1;
}

function taiGoiY() {
    dongGoiY();
    const boHuy = new AbortController();
    yeuCau = boHuy;
    henGio = setTimeout(async () => {
        const url = new URL(formLoc.action);
        url.search = new URLSearchParams(new FormData(formLoc));
        url.searchParams.set('goiY', '1');
        try {
            const phanHoi = await fetch(url, { signal: boHuy.signal });
            if (!phanHoi.ok || phanHoi.redirected) return;
            const tenSach = await phanHoi.json();
            if (boHuy.signal.aborted || tenSach.length === 0) return;
            danhSachGoiY.replaceChildren(...tenSach.map((ten, i) => {
                const muc = document.createElement('li');
                muc.id = `goiYTenSach-${i}`;
                muc.setAttribute('role', 'option');
                muc.setAttribute('aria-selected', 'false');
                muc.textContent = ten;
                return muc;
            }));
            danhSachGoiY.hidden = false;
            oTenSach.setAttribute('aria-expanded', 'true');
        } catch {
            // Biểu mẫu lọc vẫn dùng được khi yêu cầu gợi ý bị hủy hoặc gặp lỗi.
        } finally {
            if (yeuCau === boHuy) yeuCau = null;
        }
    }, 120);
}

function chonGoiY(muc) {
    oTenSach.value = muc.textContent;
    dongGoiY();
    formLoc.requestSubmit();
}

oTenSach.addEventListener('focus', taiGoiY);
oTenSach.addEventListener('click', () => {
    if (danhSachGoiY.hidden && !yeuCau) taiGoiY();
});
oTenSach.addEventListener('input', taiGoiY);
oTenSach.addEventListener('blur', dongGoiY);
oTenSach.addEventListener('change', () => formLoc.requestSubmit());
danhSachGoiY.addEventListener('mousedown', (suKien) => suKien.preventDefault());
danhSachGoiY.addEventListener('click', (suKien) => {
    const muc = suKien.target.closest('[role="option"]');
    if (muc) chonGoiY(muc);
});

oTenSach.addEventListener('keydown', (suKien) => {
    if (suKien.isComposing) return;
    if (suKien.key === 'Escape' && (!danhSachGoiY.hidden || yeuCau)) {
        suKien.preventDefault();
        dongGoiY();
        return;
    }
    if (danhSachGoiY.hidden) return;
    const cacMuc = danhSachGoiY.children;
    if (suKien.key === 'Enter' && viTri >= 0) {
        suKien.preventDefault();
        chonGoiY(cacMuc[viTri]);
    } else if (suKien.key === 'ArrowDown' || suKien.key === 'ArrowUp') {
        suKien.preventDefault();
        const buoc = suKien.key === 'ArrowDown' ? 1 : -1;
        cacMuc[viTri]?.setAttribute('aria-selected', 'false');
        viTri = Math.max(0, Math.min(viTri + buoc, cacMuc.length - 1));
        const muc = cacMuc[viTri];
        muc.setAttribute('aria-selected', 'true');
        oTenSach.setAttribute('aria-activedescendant', muc.id);
        muc.scrollIntoView({ block: 'nearest' });
    }
});

formLoc.querySelectorAll('select').forEach((chon) => chon.addEventListener('change', () => formLoc.requestSubmit()));

document.addEventListener('keydown', (suKien) => {
    if (suKien.altKey || suKien.ctrlKey || suKien.metaKey || suKien.shiftKey) return;
    if (suKien.target.closest('input, select, textarea, button, a, [contenteditable="true"]')) return;
    const trangKe = document.querySelector(suKien.key === 'ArrowLeft' ? '[aria-label="Trang trước"]' :
        suKien.key === 'ArrowRight' ? '[aria-label="Trang sau"]' : '');
    if (trangKe) window.location.assign(trangKe.href);
});
