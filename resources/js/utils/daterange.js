import moment from "moment";
import "daterangepicker";
import $      from "jquery";

export function initDateRangePicker(displaySelector, hiddenSelector) {
    if ($(displaySelector).length && $.fn.daterangepicker) {
        let start = moment().subtract(6, "days");
        let end   = moment();

        function updateRange(start, end) {
            $(displaySelector + " span").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            $(hiddenSelector).val(start.format("YYYY-MM-DD") + " - " + end.format("YYYY-MM-DD"));
        }

        $(displaySelector).daterangepicker({
            startDate : start,
            endDate   : end,
            ranges    : {
                Today           : [moment(), moment()],
                Yesterday       : [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Last 7 Days"   : [moment().subtract(6, "days"), moment()],
                "Last 30 Days"  : [moment().subtract(29, "days"), moment()],
                "This Month"    : [moment().startOf("month"), moment().endOf("month")],
                "Last Month"    : [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")],
                "Last 6 Months" : [moment().subtract(6, "months").startOf("month"), moment().endOf("month")],
                "Last 1 Year"   : [moment().subtract(1, "year").startOf("month"), moment().endOf("month")]
            }
        }, updateRange);

        updateRange(start, end);
    }
}
