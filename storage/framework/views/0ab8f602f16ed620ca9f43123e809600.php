

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .input-guru {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        box-shadow: none;
        text-align: center;
        padding: 5px;
        font-size: inherit;
        color: inherit;
    }

    .input-guru:focus {
        border: none;
        outline: none;
        box-shadow: none;
    }

    .input-guru::placeholder {
        color: #888;
    }

    /* Tombol Tambah Guru */
    .btn-tambah-guru {
        background-color: #dedede;
        color: #000;
        border: none;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        margin-bottom: 8px;
    }

    .btn-tambah-guru:hover {
        background-color: #cccccc;
    }

    /* Tombol Aksi */
    .btn-aksi {
        background-color: #dedede;
        color: #000;
        border: 1px solid #999;
        border-radius: 4px;
        padding: 2px 5px;
        font-size: 11px;
        font-weight: normal;
        cursor: pointer;
        margin: 1px;
    }

    .btn-aksi:hover {
        background-color: #cccccc;
    }
</style>

<div class="guru-card">

    <h2 class="guru-title">Data Guru</h2>

    <button type="button" id="tambahGuru" class="btn-tambah-guru">
        + Tambah Guru
    </button>

    <div class="table-wrapper">

        <table class="table-guru">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="dataGuru">

                <tr>
                    <td>1</td>
                    <td><div class="foto-guru">👨🏻</div></td>
                    <td>Pa Andi</td>
                    <td>Figma</td>
                    <td>
                        <button type="button" class="btn-aksi editGuru">
                            Edit
                        </button>
                        <button type="button" class="btn-aksi hapusGuru">
                            Hapus
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td><div class="foto-guru">👨🏻</div></td>
                    <td>Bu Sumin ar</td>
                    <td>Brd</td>
                    <td>
                        <button type="button" class="btn-aksi editGuru">
                            Edit
                        </button>
                        <button type="button" class="btn-aksi hapusGuru">
                            Hapus
                        </button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tombolTambah = document.getElementById('tambahGuru');
    const dataGuru = document.getElementById('dataGuru');

    // Membuat input
    function buatInput(nilai, tipe = 'text') {
        const input = document.createElement('input');

        input.type = tipe;
        input.className = 'input-guru';
        input.value = nilai;

        return input;
    }

    // Mengubah baris menjadi mode edit
    function editGuru(baris) {

        if (baris.dataset.editing === 'true') return;

        baris.dataset.editing = 'true';

        const nilai = [
            baris.cells[0].textContent.trim(),
            baris.cells[1].textContent.trim(),
            baris.cells[2].textContent.trim(),
            baris.cells[3].textContent.trim()
        ];

        // Kolom No
        baris.cells[0].replaceChildren(
            buatInput(nilai[0], 'number')
        );

        // Kolom Foto
        baris.cells[1].replaceChildren(
            buatInput(nilai[1])
        );

        // Kolom Nama Guru
        baris.cells[2].replaceChildren(
            buatInput(nilai[2])
        );

        // Kolom Mata Pelajaran
        baris.cells[3].replaceChildren(
            buatInput(nilai[3])
        );

        // Tombol Simpan dan Batal
        baris.cells[4].innerHTML = `
            <button type="button" class="btn-aksi simpanGuru">
                Simpan
            </button>

            <button type="button" class="btn-aksi batalGuru">
                Batal
            </button>
        `;

    }

    // Menyimpan perubahan
    function simpanGuru(baris) {

        const inputs = baris.querySelectorAll('.input-guru');

        const nomor = inputs[0].value.trim();
        const foto = inputs[1].value.trim();
        const nama = inputs[2].value.trim();
        const mapel = inputs[3].value.trim();

        if (!nomor || !nama || !mapel) {
            alert('Nomor, nama guru, dan mata pelajaran harus diisi!');
            return;
        }

        // Menyimpan nilai ke tabel
        baris.cells[0].textContent = nomor;

        const fotoDiv = document.createElement('div');
        fotoDiv.className = 'foto-guru';
        fotoDiv.textContent = foto || '👨🏻';

        baris.cells[1].replaceChildren(fotoDiv);

        baris.cells[2].textContent = nama;
        baris.cells[3].textContent = mapel;

        // Mengembalikan tombol
        baris.cells[4].innerHTML = `
            <button type="button" class="btn-aksi editGuru">
                Edit
            </button>

            <button type="button" class="btn-aksi hapusGuru">
                Hapus
            </button>
        `;

        baris.dataset.editing = 'false';
    }

    // Membatalkan perubahan
    function batalGuru(baris) {

        const dataLama = baris.dataset.dataLama;

        if (dataLama) {
            const data = JSON.parse(dataLama);

            baris.cells[0].textContent = data[0];

            const fotoDiv = document.createElement('div');
            fotoDiv.className = 'foto-guru';
            fotoDiv.textContent = data[1] || '👨🏻';

            baris.cells[1].replaceChildren(fotoDiv);

            baris.cells[2].textContent = data[2];
            baris.cells[3].textContent = data[3];

            baris.cells[4].innerHTML = `
                <button type="button" class="btn-aksi editGuru">
                    Edit
                </button>

                <button type="button" class="btn-aksi hapusGuru">
                    Hapus
                </button>
            `;

            baris.dataset.editing = 'false';
            return;
        }

        // Jika baris baru belum disimpan, hapus saja
        baris.remove();
    }

    // Event tombol tabel
    dataGuru.addEventListener('click', function(e) {

        const tombol = e.target.closest('button');

        if (!tombol) return;

        const baris = tombol.closest('tr');

        if (tombol.classList.contains('editGuru')) {

            // Simpan data lama untuk fitur batal
            baris.dataset.dataLama = JSON.stringify([
                baris.cells[0].textContent.trim(),
                baris.cells[1].textContent.trim(),
                baris.cells[2].textContent.trim(),
                baris.cells[3].textContent.trim()
            ]);

            editGuru(baris);

        }

        else if (tombol.classList.contains('simpanGuru')) {
            simpanGuru(baris);
        }

        else if (tombol.classList.contains('batalGuru')) {
            batalGuru(baris);
        }

        else if (tombol.classList.contains('hapusGuru')) {

            if (confirm('Yakin ingin menghapus data guru ini?')) {
                baris.remove();
            }

        }

    });

    // Tombol tambah guru
    tombolTambah.addEventListener('click', function() {

        const nomor = dataGuru.querySelectorAll('tr').length + 1;

        const baris = document.createElement('tr');

        baris.innerHTML = `
            <td>${nomor}</td>
            <td><div class="foto-guru">👨🏻</div></td>
            <td></td>
            <td></td>
            <td>
                <button type="button" class="btn-aksi editGuru">
                    Edit
                </button>
                <button type="button" class="btn-aksi hapusGuru">
                    Hapus
                </button>
            </td>
        `;

        dataGuru.appendChild(baris);

        // Langsung masuk mode edit
        baris.dataset.dataLama = '';
        editGuru(baris);

    });

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\pcppl\project-asasmardiana-laravel13\resources\views/portofolio/guru.blade.php ENDPATH**/ ?>