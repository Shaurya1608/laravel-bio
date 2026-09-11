<script src="{{url('/')}}/admin_assets/js/jquery-3.7.1.min.js" ></script> 
<!--<script src="{{url('/')}}/front_new_assets/js/jquery-3.6.0.min.js"></script>-->

<script src="{{url('/')}}/admin_assets/js/bootstrap.bundle.min.js" ></script>

<script src="{{url('/')}}/admin_assets/plugins/slimscroll/jquery.slimscroll.min.js"
    ></script>

@if ((Request::segment(1)=='dashboard' && Request::segment(2)=='admin'))



    <script src="{{url('/')}}/admin_assets/plugins/raphael/raphael.min.js" ></script>
    <script src="{{url('/')}}/admin_assets/plugins/morris/morris.min.js" ></script>
    <script src="{{url('/')}}/admin_assets/js/admin_chart.morris.js" ></script>
@endif


<script src="{{url('/')}}/admin_assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="{{url('/')}}/admin_assets/plugins/datatables/datatables.min.js" ></script>


<script src="{{url('/')}}/admin_assets/js/script.js" ></script>
<script src="{{url('/')}}/admin_assets/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
    ></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDKDAaoe4-F1_oBIkNR7LAGKjGBa3f1EWo&libraries=places"> </script>
<script>
    $(document).ready(function() {
            var cls="{{(Request::segment(1)=='admin' ? Request::segment(2) : Request::segment(1))}}";
            $("."+cls).addClass('active');
            $("."+cls).click();
            // $(".<?php echo Request::segment(1)??'dd' ?>").css('color','#6c6be8');
            toastr.options = {
				'closeButton': true,
				'debug': false,
				'newestOnTop': false,
				'progressBar': false,
				'positionClass': 'toast-top-right',
				'preventDuplicates': false,
				'showDuration': '1000',
				'hideDuration': '1000',
				'timeOut': '3000',
				'extendedTimeOut': '1000',
				'showEasing': 'swing',
				'hideEasing': 'linear',
				'showMethod': 'fadeIn',
				'hideMethod': 'fadeOut',
			}
             setTimeout(() => {
                $('.alert').remove();
               
            }, 4000);
    });

    $( document ).on( 'keypress', '.numberonly', function(e){
        var charCode = (e.which) ? e.which : e.keyCode
        if (String.fromCharCode(charCode).match(/[^0-9]/g))
            return false;
    } );
    function btnload_out()
    {
        
        $('.btnload').html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
        $('.btnload').attr('disabled','disabled');
        
        setTimeout(() => {
            $('.btnload').html('Save');
            $('.btnload').removeAttr('disabled');
        }, 2000);
       
    }
    $('.btnload_click').click(function(){
        var o_name=$(this).html();
        $(this).html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
        setTimeout(() => {
            $(this).attr('disabled','disabled');
        }, 100);
        
        setTimeout(() => {
            $(this).html(o_name);
            $(this).removeAttr('disabled');
        }, 2000);
        
    })
    $('.btn_load').click(function(){
        var o_name=$(this).html();
        //alert(o_name);
        $(this).html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
        
        setTimeout(() => {
            $(this).attr('disabled','disabled');
        }, 100);
        setTimeout(() => {
            $(this).html(o_name);
            $(this).removeAttr('disabled');
        }, 4000);
    });
</script>