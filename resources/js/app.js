import $       from "jquery";
import "select2";
import select2 from "select2";
import "bootstrap";

import "./main.js";

import Alpine from "alpinejs";

window.$      = $;
window.jQuery = $;

select2();

window.Alpine = Alpine;
Alpine.start();

