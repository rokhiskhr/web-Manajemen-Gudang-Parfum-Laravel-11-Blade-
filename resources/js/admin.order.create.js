document.addEventListener('DOMContentLoaded', function () {
    const materials = window.allMaterialsData || [];
    let cartIndex = 0;

    const filterProduk = document.getElementById('filter-produk');
    const selectVarian = document.getElementById('select-produk-varian');
    const jumlahInput = document.getElementById('jumlah-produk');
    const btnTambah = document.getElementById('btn-tambah-keranjang');
    const tbody = document.getElementById('keranjang-body');

    // LOGIKA FILTER VARIAN
    if (filterProduk) {
        filterProduk.addEventListener('change', function () {
            const selectedBrand = this.value.trim();
            selectVarian.innerHTML = '<option value="">- pilih varian -</option>';

            if (selectedBrand) {
                // Filter material berdasarkan nama_barang (Joliblis, Aerum, dll)
                const filtered = materials.filter(m => m.nama_barang === selectedBrand);

                if (filtered.length > 0) {
                    filtered.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = item.varian ? item.varian : 'Original';
                        selectVarian.appendChild(option);
                    });
                    selectVarian.disabled = false;
                } else {
                    selectVarian.innerHTML = '<option value="">Varian tidak tersedia</option>';
                    selectVarian.disabled = true;
                }
            } else {
                selectVarian.disabled = true;
            }
        });
    }

    // LOGIKA TAMBAH KE KERANJANG
    if (btnTambah) {
        btnTambah.onclick = function () {
            const brandName = filterProduk.value;
            const productId = selectVarian.value;
            const variantText = selectVarian.options[selectVarian.selectedIndex].text;
            const jumlah = jumlahInput.value;

            if (!productId || jumlah <= 0) {
                alert("Lengkapi data produk dan jumlah!");
                return;
            }

            // Hapus baris kosong
            const emptyRow = document.getElementById('empty-row');
            if (emptyRow) emptyRow.remove();

            const row = document.createElement('tr');
            row.className = 'border-b hover:bg-gray-50';
            row.innerHTML = `
                <td class="p-3">
                    <span class="font-medium text-gray-800">${brandName} - ${variantText}</span>
                    <input type="hidden" name="produk[${cartIndex}][id_produk]" value="${productId}">
                </td>
                <td class="p-3 text-center">
                    <input type="number" name="produk[${cartIndex}][jumlah]" value="${jumlah}" class="w-20 border rounded px-2 py-1 text-center">
                </td>
                <td class="p-3 text-center">
                    <button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">Hapus</button>
                </td>
            `;

            tbody.appendChild(row);
            cartIndex++;
            jumlahInput.value = 0;
        };
    }
});