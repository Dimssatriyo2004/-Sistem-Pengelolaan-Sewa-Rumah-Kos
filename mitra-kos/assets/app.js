// Dialog hapus penyewa
document.querySelectorAll('[data-hapus]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var d = document.getElementById('dlg-hapus');
    if (!d) return;
    d.querySelector('[name=id]').value = btn.dataset.id;
    d.querySelector('[data-nama]').textContent = btn.dataset.nama + ' · Kamar ' + btn.dataset.kamar;
    d.showModal();
  });
});
document.querySelectorAll('[data-close]').forEach(function (btn) {
  btn.addEventListener('click', function () { btn.closest('dialog').close(); });
});
// Tampilkan / sembunyikan password
document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var i = document.getElementById(btn.dataset.togglePass);
    if (i) i.type = i.type === 'password' ? 'text' : 'password';
  });
});
