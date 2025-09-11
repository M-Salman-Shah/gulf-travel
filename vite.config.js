import { defineConfig } from "vite";
import laravel          from "laravel-vite-plugin";
import path             from "path";

export default defineConfig({
    plugins      : [laravel({
        input   : ["resources/js/app.js", "resources/css/app.css"],
        refresh : true
    })],
    resolve      : {
        alias : {
            jquery : "jquery/dist/jquery.js",
            moment : path.resolve("node_modules/moment/moment.js")
        }
    },
    optimizeDeps : {
        include : ["jquery", "select2", "moment", "daterangepicker"]
    }
});
