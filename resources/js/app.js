import $       from "jquery";
window.$      = $;
window.jQuery = $;

import moment from "moment";
window.moment = moment;

import "select2";
import select2 from "select2";
// import "bootstrap";
import "bootstrap/dist/js/bootstrap.bundle.min.js";
import "bootstrap/dist/css/bootstrap.min.css";



import "daterangepicker";        // import JS plugin
import "daterangepicker/daterangepicker.css"; // import CSS

import "./main.js";

import Alpine from "alpinejs";

select2();

window.Alpine = Alpine;
Alpine.start();

import { createIcons, icons } from 'lucide';

createIcons({ icons });

