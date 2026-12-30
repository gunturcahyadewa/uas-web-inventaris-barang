(() => {
  const base = document.getElementById('barang').dataset.base;
  const input = document.getElementById('keyword');
  const list = document.getElementById('barang-list');
  const nav = document.getElementById('pagination');
  const filter = document.getElementById('kategori');
  const { csrf, admin } = document.getElementById('barang').dataset;
  const status = document.getElementById('status');
  const rupiah = (n) => 'Rp ' + Math.round(Number(n)).toLocaleString('id-ID');
  let timer;
  let latest = 0;

  function el(tag, props = {}, ...children) {
    const node = Object.assign(document.createElement(tag), props);
    node.append(...children);
    return node;
  }

  function row(item) {
    const img = el('td');
    if (item.gambar) {
      img.append(el('img', {
        className: 'thumb', alt: item.nama, loading: 'lazy',
        src: `${base}/${item.gambar.replace(/^\/+/, '')}`
      }));
    }
    const form = el('form', { method: 'post', action: `${base}/barang/hapus` },
      el('input', { type: 'hidden', name: 'id', value: item.id_barang }),
      el('input', { type: 'hidden', name: 'csrf', value: csrf }),
      el('button', { className: 'btn btn-danger btn-sm' }, 'Hapus'));
    form.onsubmit = () => confirm('Yakin ingin menghapus data?');
    const edit = el('a', {
      className: 'btn btn-ghost btn-sm',
      href: `${base}/barang/ubah?id=${item.id_barang}`
    }, 'Ubah');

    return el('tr', {}, img,
      el('td', {}, item.nama),
      el('td', {}, item.kategori),
      el('td', { className: 'num' }, rupiah(item.harga_beli)),
      el('td', { className: 'num' }, rupiah(item.harga_jual)),
      el('td', { className: 'num' }, String(item.stok)),
      ...(admin ? [el('td', { className: 'actions' }, edit, form)] : []));
  }

  function labelled(item) {
    const tr = row(item);
    const names = ['', 'Nama', 'Kategori', 'Harga beli', 'Harga jual', 'Stok', ''];
    [...tr.children].forEach((td, i) => { td.dataset.label = names[i]; });
    return tr;
  }

  function button(text, page, disabled) {
    return el('button', {
      type: 'button', className: 'btn btn-sm', disabled,
      onclick: () => load(page)
    }, text);
  }

  async function load(page) {
    const id = ++latest;
    status.textContent = 'Memuat data...';
    try {
      const params = new URLSearchParams({ q: input.value.trim(), kategori: filter.value, page });
      const res = await fetch(`${base}/api/barang-list.php?${params}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const { data, pagination: p } = await res.json();
      if (id !== latest) return;

      list.replaceChildren(...data.map(labelled));
      status.textContent = p.total ? `${p.total} data ditemukan.` : 'Data tidak ditemukan.';
      nav.replaceChildren();
      if (p.total_pages > 1) {
        nav.append(
          button('Sebelumnya', p.current_page - 1, p.current_page <= 1),
          ` Halaman ${p.current_page} dari ${p.total_pages} `,
          button('Berikutnya', p.current_page + 1, p.current_page >= p.total_pages));
      }
    } catch (error) {
      if (id !== latest) return;
      list.replaceChildren();
      nav.replaceChildren();
      status.textContent = 'Data gagal dimuat.';
      console.error(error);
    }
  }

  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => load(1), 350);
  });
  filter.addEventListener('change', () => load(1));
  load(1);
})();