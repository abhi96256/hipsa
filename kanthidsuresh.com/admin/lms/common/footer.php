 <footer class="main-footer">
                <div class="pull-right hidden-xs"> <b>Version</b> 2.4.0 </div> © ERNESTOMEDA 2019. ALL RIGHTS RESERVED.</footer>
            <div class="control-sidebar-bg"></div>
        </div>
        
        <script src="./bower_components/jquery/dist/jquery.min.js"></script>
        <script src="./bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
        <script src="./bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="./bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
        <script src="./bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
        <script src="./bower_components/fastclick/lib/fastclick.js"></script>
        <script src="./dist/js/adminlte.min.js"></script>
        <script src="./dist/js/demo.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <!-- page script -->
        <script>
            //Datatable script
            $(function () {
                $('#example1').DataTable();
                $('#example2').DataTable({
                    'paging': true,
                    'lengthChange': true,
                    'pageLength': 50,
                    //"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    'searching': true,
                    'ordering': true,
                    'info': true,
                    'autoWidth': true,
                    'order': [[ 0, "asc" ]]
                });
            });
            
            //Datepicker script
            $( function() {
                var dateFormat = "mm/dd/yy",
                from = $( "#from" )
                .datepicker({
                    defaultDate: "+1w",
                    changeMonth: true,
                    numberOfMonths: 3
                })
                .on( "change", function() {
                    to.datepicker( "option", "minDate", getDate( this ) );
                }),
                to = $( "#to" ).datepicker({
                    defaultDate: "+1w",
                    changeMonth: true,
                    numberOfMonths: 3
                })
                .on( "change", function() {
                    from.datepicker( "option", "maxDate", getDate( this ) );
                });

                function getDate( element ) {
                    var date;
                    try {
                        date = $.datepicker.parseDate( dateFormat, element.value );
                    } catch( error ) {
                        date = null;
                    }
                    return date;
                }
            });
        </script>
    </body>
</html>