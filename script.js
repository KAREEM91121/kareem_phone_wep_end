function removeCard(id){
  const el = document.getElementById('card-'+id);
  el.classList.add('fade-out'); // تأثير الاختفاء
  // بعد 300ms نرسل طلب GET لتحديث السلة
  setTimeout(() => {
    window.location.href = "cart.php?action=remove&id=" + id;
  }, 300);
}
function toggleMobileDropdown(){
    const dropdown = document.querySelector('.mobile-nav .mobile-dropdown');
    dropdown.style.display = dropdown.style.display==='block'?'none':'block';
}
