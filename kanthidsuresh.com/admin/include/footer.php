  <!-- footer content -->
        <footer>
          <div class="pull-right">
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
    </div>

<!-- jQuery -->
 
 
<!--  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>  -->
<script src="vendors/jquery/dist/jquery.min.js"></script> 
<script type="text/javascript" src="vendors/jquery/dist/jquery.form.js"></script>
<!-- Bootstrap -->
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- FastClick -->
<script src="vendors/fastclick/lib/fastclick.js"></script>
<!-- NProgress -->
<script src="vendors/nprogress/nprogress.js"></script>
<!-- gauge.js -->
<script src="vendors/gauge.js/dist/gauge.min.js"></script>
<!-- bootstrap-progressbar -->
<script src="vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
<!-- iCheck -->
<script src="vendors/switchery/dist/switchery.min.js"></script>
<!-- Datatables script -->
<script src="vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
<script src="vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
<script src="vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
<script src="vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
<script src="vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
<!--  <script src="vendors/datatables.net-scroller/js/datatables.scroller.min.js"></script> -->
<!--  <script src="vendors/jszip/dist/jszip.min.js"></script>
<script src="vendors/pdfmake/build/pdfmake.min.js"></script> -->
<script src="vendors/pdfmake/build/vfs_fonts.js"></script>
 
<script src="vendors/switchery/dist/switchery.min.js"></script>
<!-- Parsley -->
    <!-- <script src="vendors/parsleyjs/dist/parsley.min.js"></script> -->
 
<!-- bootstrap-daterangepicker -->
<script src="vendors/moment/min/moment.min.js"></script>
    <script src="vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="vendors/validator/validator.js"></script>
<!-- Custom Theme Scripts -->
<script src="build/js/custom.min.js"></script>

  <!-- /validator -->
<script type="text/javascript" src="js/bootstrap-datepicker.min.js"></script>

 <script type="text/javascript">
 
      $(document).ready(function() {
        var handleDataTableButtons = function() {
        //   if ($("#datatable-buttons").length) {
        //     $("#datatable-buttons").DataTable({
        //       dom: "Bfrtip",
        //       buttons: [
        //         {
        //           extend: "copy",
        //           className: "btn-sm"
        //         },
        //         {
        //           extend: "csv",
        //           className: "btn-sm"
        //         },
        //         {
        //           extend: "excel",
        //           className: "btn-sm"
        //         },
        //         {
        //           extend: "pdfHtml5",
        //           className: "btn-sm"
        //         },
        //         {
        //           extend: "print",
        //           className: "btn-sm"
        //         },
        //       ],
        //       responsive: true
        //     });
        //   }
        };

        TableManageButtons = function() {
          "use strict";
          return {
            init: function() {
              handleDataTableButtons();
            }
          };
        }();

        $('#datatable').dataTable();

        $('#datatable-keytable').DataTable({
          keys: true
        });

        $('#datatable-responsive').DataTable();

        $('#datatable-scroller').DataTable({
          ajax: "js/datatables/json/scroller-demo.json",
          deferRender: true,
          scrollY: 380,
          scrollCollapse: true,
          scroller: true
        });

        $('#datatable-fixed-header').DataTable({
          fixedHeader: true
        });

        var $datatable = $('#datatable-checkbox');

        $datatable.dataTable({
          'order': [[ 1, 'asc' ]],
          'columnDefs': [
            { orderable: false, targets: [0] }
          ]
        });
        $datatable.on('draw.dt', function() {
          $('input').iCheck({
            checkboxClass: 'icheckbox_flat-green'
          });
        });
        TableManageButtons.init();
      });
    </script>

<script language="javascript">
document.addEventListener('contextmenu', event => event.preventDefault());
</script>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
var pdfID;
$('.getpageName').keyup(function() { 
pdfID = this.value; 
pdfID = pdfID.replace(/ /gi,'-');
pdfID=pdfID.toLowerCase();
$("#setpageName").val(pdfID);


});
</script>



<?php include "additional_scripts.php" ; ?>
</body>
</html>