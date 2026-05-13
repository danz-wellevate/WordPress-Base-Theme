import { defineConfig } from "vite";
import path from "path";

export default defineConfig(({ mode }) => ({
  build: {
    outDir: "dist",
    emptyOutDir: true,
    sourcemap: mode === "development",
    cssCodeSplit: false,
    rollupOptions: {
      input: path.resolve(__dirname, "assets/js/main.js"),
      external: [
        "gsap",
        "gsap/ScrollTrigger",
        "gsap/CustomEase",
        "gsap/ScrollToPlugin",
      ],
      output: {
        format: "iife",
        name: "Theme",
        entryFileNames: "bundle.js",
        assetFileNames: (info) => {
          if (info.name?.endsWith(".css")) return "bundle.css";
          return "assets/[name][ext]";
        },
        globals: {
          gsap: "gsap",
          "gsap/ScrollTrigger": "ScrollTrigger",
          "gsap/CustomEase": "CustomEase",
          "gsap/ScrollToPlugin": "ScrollToPlugin",
        },
      },
    },
  },
  resolve: {
    alias: {
      js: path.resolve(__dirname, "assets/js"),
      scss: path.resolve(__dirname, "assets/scss"),
    },
  },
}));
