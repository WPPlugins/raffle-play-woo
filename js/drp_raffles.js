(function($){
    "use strict";
    var selected_row = -1;
    var current_date = 0;
    const D_FUTURE_2099 = 4073587200;

    $(document).ready(function(){
        
        Init(); 

    });

    function Init(){

             
        $('.btn-add').on('click', function(){
        
            $('#modalSaveEdit .modal-title').text( rpwoo_local_lng.new_raffle );
            $('#modal_action').val('-1');
            $('#modalSaveEdit').modal({
                backdrop: 'static',
                show : true
            });
        });

        $('.btn-edit').on('click', function(){
        

            $('#modalSaveEdit .modal-title').text( rpwoo_local_lng.edit_raffle );
            $('#modalSaveEdit').modal({
                backdrop: 'static',
                show : true
            });
            
        });

        $('#email_extra_inherit').on('change', function(){
            
            if( $( this ).prop('checked') ){
               $('#email_extra').prop('readonly', true); 
            }else{
                $('#email_extra').prop('readonly', false );
            }
        });

        $('#btnSave').on('click', function(){                               
           $('#modalSaveEdit').modal('hide'); 

        });

    }


})(this.jQuery);