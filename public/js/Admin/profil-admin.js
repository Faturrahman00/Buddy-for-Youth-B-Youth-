/**
 * profil-admin.js — Inline edit mode for profil admin page with AJAX update
 */
(function () {
  'use strict';

  const editableFields = ['Nama', 'Email', 'JK'];

  const btnEdit = document.getElementById('btnEditProfil');
  const editActions = document.getElementById('profilEditActions');
  const form = document.getElementById('formProfilAdmin');

  if (!btnEdit) return;

  btnEdit.addEventListener('click', enterEditMode);

  function enterEditMode() {
    editableFields.forEach(f => {
      const disp = document.getElementById('display' + f);
      const inp  = document.getElementById('input' + f);
      if (disp && inp) { 
        disp.style.display = 'none'; 
        inp.style.display = 'block'; 
      }
    });
    if (editActions) editActions.style.display = 'flex';
    btnEdit.style.display = 'none';

    const firstInput = document.getElementById('inputNama');
    if (firstInput) firstInput.focus();
  }

  window.cancelEditProfil = function () {
    editableFields.forEach(f => {
      const disp = document.getElementById('display' + f);
      const inp  = document.getElementById('input' + f);
      if (disp && inp) { 
        disp.style.display = 'block'; 
        inp.style.display = 'none'; 
      }
    });

    // Reset input fields back to current display text
    const dispNama = document.getElementById('displayNama');
    const inputNama = document.getElementById('inputNama');
    if (dispNama && inputNama) inputNama.value = dispNama.textContent.trim();

    const dispEmail = document.getElementById('displayEmail');
    const inputEmail = document.getElementById('inputEmail');
    if (dispEmail && inputEmail) inputEmail.value = dispEmail.textContent.trim();

    const dispJK = document.getElementById('displayJK');
    const inputJK = document.getElementById('inputJK');
    if (dispJK && inputJK) {
      const jkVal = dispJK.textContent.trim();
      inputJK.value = (jkVal === 'Laki-laki' || jkVal === 'Perempuan') ? jkVal : '';
    }

    if (editActions) editActions.style.display = 'none';
    btnEdit.style.display = 'inline-flex';

    if (typeof window.hideGlassLoading === 'function') {
      window.hideGlassLoading();
    }
  };

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      // Ensure global loading overlay is dismissed if triggered
      if (typeof window.hideGlassLoading === 'function') {
        window.hideGlassLoading();
      }

      const nama = document.getElementById('inputNama') ? document.getElementById('inputNama').value.trim() : '';
      const email = document.getElementById('inputEmail') ? document.getElementById('inputEmail').value.trim() : '';
      const jenisKelamin = document.getElementById('inputJK') ? document.getElementById('inputJK').value : '';

      if (!nama || !email || !jenisKelamin) {
        alert('Nama, Email, dan Jenis Kelamin wajib diisi.');
        return;
      }

      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta 
        ? csrfMeta.getAttribute('content') 
        : (document.querySelector('input[name="_token"]') ? document.querySelector('input[name="_token"]').value : '');

      const submitBtn = form.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin 1s linear infinite;">
            <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
            <path d="M12 2a10 10 0 0 1 10 10"></path>
          </svg>
          Menyimpan...
        `;
      }

      fetch(form.action, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
          _method: 'PUT',
          nama: nama,
          email: email,
          jenis_kelamin: jenisKelamin
        })
      })
      .then(async response => {
        let data = {};
        try {
          data = await response.json();
        } catch (_) {}

        if (!response.ok) {
          let errorMsg = data.message || 'Gagal memperbarui profil.';
          if (data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && data.errors[firstKey][0]) {
              errorMsg = data.errors[firstKey][0];
            }
          }
          throw new Error(errorMsg);
        }
        return data;
      })
      .then(res => {
        // Update display text values
        if (document.getElementById('displayNama')) document.getElementById('displayNama').textContent = res.data.nama;
        if (document.getElementById('displayEmail')) document.getElementById('displayEmail').textContent = res.data.email;
        if (document.getElementById('displayJK')) document.getElementById('displayJK').textContent = res.data.jenis_kelamin || '-';

        // Update header card
        if (document.getElementById('headerNamaDisplay')) document.getElementById('headerNamaDisplay').textContent = res.data.nama;
        if (document.getElementById('headerEmailDisplay')) document.getElementById('headerEmailDisplay').textContent = res.data.email;
        
        // Update avatar initials
        const nameParts = (res.data.nama || '').trim().split(/\s+/);
        let initials = '';
        if (nameParts.length >= 2) {
          initials = (nameParts[0][0] + nameParts[nameParts.length - 1][0]).toUpperCase();
        } else {
          initials = (res.data.nama || 'AD').substring(0, 2).toUpperCase();
        }
        const avatarEl = document.getElementById('headerAvatarDisplay');
        if (avatarEl) avatarEl.textContent = initials;

        // Also update navbar user name if present
        const navbarUserName = document.querySelector('.topbar-user .user-name-small');
        if (navbarUserName) navbarUserName.textContent = res.data.nama;

        // Close edit mode
        editableFields.forEach(f => {
          const disp = document.getElementById('display' + f);
          const inp  = document.getElementById('input' + f);
          if (disp && inp) { disp.style.display = 'block'; inp.style.display = 'none'; }
        });
        if (editActions) editActions.style.display = 'none';
        btnEdit.style.display = 'inline-flex';

        // Show toast
        const toast = document.getElementById('profilToast');
        if (toast) {
          toast.style.display = 'flex';
          toast.style.opacity = '1';
          setTimeout(() => { toast.style.opacity = '0'; }, 2500);
          setTimeout(() => { toast.style.display = 'none'; toast.style.opacity = '1'; }, 3000);
        }
      })
      .catch(err => {
        alert(err.message || 'Terjadi kesalahan saat menyimpan profil.');
      })
      .finally(() => {
        if (typeof window.hideGlassLoading === 'function') {
          window.hideGlassLoading();
        }
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnText;
        }
      });
    });
  }
})();
