<dialog id="preview" aria-label="Lihat cepat produk">
    <button type="button" aria-label="Tutup" class="preview-close">×</button>
    <p role="status"></p>
    <div class="preview-grid" hidden>
        <div class="detail-gallery">
            <div class="detail-photo"><img alt=""></div>
            <div class="photo-strip"></div>
        </div>
        <form method="post" action="{{ route('cart.items.store') }}">
            @csrf
            <input name="product_id" type="hidden">
            <input name="quantity" value="1" type="hidden">
            <small class="preview-brand"></small>
            <h2></h2>
            <strong></strong>
            <p class="preview-description"></p>
            <label>Ukuran EU<select required name="size"></select></label>
            <button class="shop-primary-button">Tambah ke Keranjang</button>
            <a class="shop-secondary-button">Lihat detail →</a>
        </form>
    </div>
</dialog>
<script>
(() => {
    const rupiah = price => 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
    const image = src => {
        const img = document.createElement('img');
        img.src = src;
        img.alt = '';
        return img;
    };
    document.querySelectorAll('.nav-search, #finder form').forEach(form => {
        const input = form.querySelector('input');
        const list = document.createElement('div');
        list.className = 'suggestions';
        list.setAttribute('aria-live', 'polite');
        if (form.matches('.nav-search')) form.append(list);
        else form.after(list);
        input.autocomplete = 'off';
        let timer, pending;
        const reset = () => {
            clearTimeout(timer);
            pending?.abort();
            list.replaceChildren();
        };
        form.addEventListener('keydown', event => {
            if (event.key === 'Escape') reset();
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                list.querySelector('a')?.focus();
            }
        });
        document.addEventListener('click', event => {
            if (!form.contains(event.target) && !list.contains(event.target)) reset();
        });
        input.addEventListener('input', () => {
            reset();
            const q = input.value.trim();
            if (q.length < 2) return;
            timer = setTimeout(async () => {
                const controller = new AbortController();
                pending = controller;
                try {
                    const url = new URL(@json(route('suggestions')));
                    url.searchParams.set('q', q);
                    const response = await fetch(url, {signal:controller.signal, headers:{Accept:'application/json'}});
                    if (!response.ok) throw new Error();
                    const products = await response.json();
                    if (controller.signal.aborted) return;
                    if (!products.length) list.textContent = 'Produk tidak ditemukan.';
                    products.forEach(item => {
                        const link = document.createElement('a');
                        link.href = item.url;
                        const price = document.createElement('small');
                        price.textContent = item.stock ? rupiah(item.price) : 'Habis';
                        link.append(image(item.image), item.name, price);
                        list.append(link);
                    });
                } catch {
                    if (!controller.signal.aborted) list.textContent = 'Tekan Enter untuk mencari di katalog.';
                }
            }, 230);
        });
    });
    const dialog = document.getElementById('preview');
    const content = dialog.querySelector('.preview-grid');
    const status = dialog.querySelector('p');
    let pending;
    dialog.querySelector('.preview-close').onclick = () => dialog.close();
    dialog.addEventListener('close', () => pending?.abort());
    document.addEventListener('click', async event => {
        const thumb = event.target.closest('.photo-strip button');
        if (thumb) {
            const gallery = thumb.closest('.detail-gallery');
            gallery.querySelector('.detail-photo img').src = thumb.querySelector('img').src;
            gallery.querySelectorAll('button').forEach(btn => btn.setAttribute('aria-pressed',String(thumb === btn)));
        }
        const trigger = event.target.closest('[data-preview]');
        if (!trigger) return;
        content.hidden = true;
        status.textContent = 'Memuat produk…';
        dialog.showModal();
        pending = new AbortController();
        try {
            const response = await fetch(trigger.dataset.preview, {signal:pending.signal,headers:{Accept:'application/json'}});
            if (!response.ok) throw new Error();
            const item = await response.json();
            const form = content.querySelector('form');
            form.elements.product_id.value = trigger.dataset.id;
            form.querySelector('h2').textContent = item.name;
            form.querySelector('strong').textContent = rupiah(item.price);
            form.querySelector('small').textContent = [item.brand,item.sport].filter(Boolean).join(' · ');
            form.querySelector('.preview-description').textContent = item.description;
            form.querySelector('a').href = item.url;
            form.elements.size.replaceChildren(new Option(item.sizes.length ? 'Pilih ukuran' : 'Stok habis',''));
            item.sizes.forEach(size => form.elements.size.add(new Option(size,size)));
            form.querySelector('button').disabled = !item.sizes.length;
            content.querySelector('.detail-photo img').src = item.photos[0];
            const strip = content.querySelector('.photo-strip');
            strip.replaceChildren();
            if (item.photos.length > 1) item.photos.forEach((src,i) => {
                const button = document.createElement('button');
                button.setAttribute('aria-label','Gambar '+(i+1));
                button.setAttribute('aria-pressed',String(!i));
                button.append(image(src));
                strip.append(button);
            });
            content.hidden = false;
            status.textContent = '';
        } catch (error) {
            if (error.name !== 'AbortError') status.textContent = 'Produk tidak tersedia. Muat ulang katalog.';
        }
    });
    const clocks = document.querySelectorAll('[data-deadline]');
    function tick() {
        clocks.forEach(el => {
            const left = Math.ceil(el.dataset.deadline - Date.now()/1000);
            if (left <= 0) {
                el.textContent = 'Promo berakhir · muat ulang harga';
                return;
            }
            el.textContent = 'Flash Sale · '+[Math.floor(left/3600),Math.floor(left/60)%60,left%60].map(n=>String(n).padStart(2,'0')).join(':');
        });
    }
    if (clocks.length) { tick(); setInterval(tick,1000); }
})();
</script>
