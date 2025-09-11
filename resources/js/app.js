import $       from "jquery";
import moment  from "moment";
import "select2";
import select2 from "select2";

import "bootstrap/dist/js/bootstrap.bundle.min.js";

import "daterangepicker/daterangepicker.js";

import Alpine                 from "alpinejs";
import { createIcons, icons } from "lucide";
import "./main.js";

window.$      = $;
window.jQuery = $;

window.moment = moment.default || moment;

select2();

window.Alpine = Alpine;
Alpine.start();

createIcons({ icons });

