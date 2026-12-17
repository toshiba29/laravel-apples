$(document).ready(function() {
    $(".eatPercent").change(function (){
        $.ajax({
            url: "/apple/eat?id=" + $(this).attr('data-id'),
            data: {'eat_percent': this.value},
            dataType: "json",
            method: "POST",
            success: function (data){
                if (data.status == 'success') {
                    $("#eatPercent_" + data.id).text(data.eat_percent);
                }
                $("#biteOff_" + data.id).val(0);
                alert(data.message);
            }
        });
    });
    $(".pickApple").click(function (){
        $.ajax({
            url: "/apple/pick?id=" + $(this).attr("data-id"),
            dataType: "json",
            method: "POST",
            success: function (data){
                if (data.status == 'success') {
                    $('#fall_' + data.id).text(data.fall);
                    $('#condition_' + data.id).text('Съедобно');
                    $('#pick_' + data.id).attr('disabled', 'disabled');
                }
                alert(data.message);
            }
        });
    })
});