// interactive JS: open register modal and populate
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.registerBtn').forEach(btn=>{
    btn.addEventListener('click', function(){
      const id = this.dataset.id;
      const title = this.dataset.title;
      document.getElementById('event_id').value = id;
      document.getElementById('event_title').value = title;
      var m = new bootstrap.Modal(document.getElementById('registerModal'));
      m.show();
    });
  });
});
