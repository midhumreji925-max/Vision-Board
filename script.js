// jQuery validates focus areas; JavaScript handles the clear confirmation.
$(function () {
  $('#visionForm').on('submit', function (event) {
    if (!$('input[name="focus[]"]:checked').length) {
      event.preventDefault();
      $('#focusError').prop('hidden', false);
      $('input[name="focus[]"]').first().trigger('focus');
    }
  });
  $('input[name="focus[]"]').on('change', function () {
    if ($('input[name="focus[]"]:checked').length) $('#focusError').prop('hidden', true);
  });
  document.getElementById('visionForm').addEventListener('reset', function (event) {
    if (!window.confirm('Clear all your answers?')) event.preventDefault();
    else $('#focusError').prop('hidden', true);
  });
});
