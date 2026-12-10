$(function(){
    function progress(){
        const fields = ['#name','#year','#goal','#habit','#quote'];
        let done = fields.filter(id => $(id).val().trim() !== '').length;
        if ($('input[name="focus[]"]:checked').length) done++;
        if ($('input[name="theme"]:checked').length) done++;
        const percent = Math.round(done / 7 * 100);
        $('#bar').css('width', percent + '%');
        $('.progress').attr('aria-valuenow', percent);
        $('#progressText').text(percent + '% of required questions complete');
    }
    $('#visionForm').on('input change', function(){
        if ($('input[name="focus[]"]:checked').length) $('#focusError').prop('hidden', true);
        progress();
    }).on('submit', function(e){
        if (!$('input[name="focus[]"]:checked').length){
            e.preventDefault();
            $('#focusError').prop('hidden', false);
            $('input[name="focus[]"]').first().trigger('focus');
        }
    }).on('reset', function(){
        setTimeout(function(){ $('#focusError').prop('hidden', true); progress(); }, 0);
    });
    progress();
});
