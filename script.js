$(document).ready(function() {
  $('#registerForm').on('submit', function(e) {
    const phone = $('input[name="phone"]').val();
    if (phone.length !== 10) {
      alert('Phone number must be 10 digits!');
      e.preventDefault();
    }
  });
});
