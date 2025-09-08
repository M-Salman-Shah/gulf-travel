import { defineConfig } from "vite";
import laravel          from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/js/app.js", "resources/css/app.css"],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            jquery: "jquery/dist/jquery.js", // 🔑 ensure single jQuery
        },
    },
    optimizeDeps: {
        include: ["jquery", "select2"],
    },
});
