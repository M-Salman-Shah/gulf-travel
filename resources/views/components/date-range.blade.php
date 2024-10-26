<div class="container my-3">
    <form id="searchForm" class="row g-3 align-items-end" action="{{ $action }}">
        <div class="col-md-4">
            <label for="{{ $id }}Range" class="form-label">Date (Range):</label>
            <div id="{{ $id }}Range"
                 class="form-control d-flex align-items-center justify-content-between"
                 style="cursor: pointer; padding: 5px 10px;">
                <i class="fa fa-calendar"></i>&nbsp;
                <span></span>
                <i class="fa fa-caret-down"></i>
            </div>
        </div>
        <input type="hidden" id="{{ $id }}" name="{{ $id }}" value="">
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
        </div>
    </form>
</div>
<script>
    $(function () {
        var start = moment().subtract(29, 'days');
        var end = moment();
        function cb(start, end) {
            $('#{{ $id }}Range span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            $('#{{ $id }}').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        $('#{{ $id }}Range').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
        cb(start, end);
    });
</script>
