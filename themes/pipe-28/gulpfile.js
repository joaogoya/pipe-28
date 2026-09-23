const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const sourcemaps = require('gulp-sourcemaps');
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const autoprefixer = require('autoprefixer');
const concat = require('gulp-concat');
const postcss = require('gulp-postcss');

const paths = {
  styles: {
    vendors: [
      './assets/css/bootstrap.min.css',
      './node_modules/@fortawesome/fontawesome-free/css/all.min.css',
      './assets/css/animate.min.css',
      './assets/css/pe-icon-7-stroke.css',
      './assets/css/magnific-popup.css',
      './assets/css/slick.css',
      './assets/css/meanmenu.min.css'
    ],
    src: [
      './assets/scss/style.scss'
    ],
    watch: './assets/scss/**/*.scss',
    dest: './assets/dist/'
  },
  fonts: {
    src: './node_modules/@fortawesome/fontawesome-free/webfonts/*',
    dest: './assets/webfonts/'
  },
  scripts: {
    src: [
      'assets/js/vendor/jquery*.js',
      'assets/js/vendor/modernizr*.js',
      'assets/js/bootstrap.bundle.min.js',
      'assets/js/slick*.js',
      'assets/js/isotope*.js',
      'assets/js/jquery.magnific-popup*.js',
      'assets/js/jquery.inview*.js',
      'assets/js/jquery.countTo*.js',
      'assets/js/jquery.easypiechart*.js',
      'assets/js/jquery.meanmenu*.js',
      'assets/js/main.js',
      '!assets/js/vendor/jquery-migrate*',
      '!assets/dist/**'
    ],
    dest: 'assets/dist/'
  }
};

// Task para copiar os arquivos de fontes mantendo a integridade binária
function copyFonts() {
  return gulp.src(paths.fonts.src, { encoding: false })
    .pipe(gulp.dest(paths.fonts.dest));
}

function buildCss() {
  return gulp.src([...paths.styles.vendors, ...paths.styles.src])
    .pipe(sourcemaps.init({ loadMaps: true }))
    .pipe(sass({ quietDeps: true }).on('error', sass.logError))
    .pipe(concat('style.min.css'))
    .pipe(postcss([autoprefixer()]))
    .pipe(cleanCSS({ level: 1 }))
    .pipe(sourcemaps.write('./'))
    .pipe(gulp.dest(paths.styles.dest));
}

function scripts() {
  return gulp.src(paths.scripts.src, { allowEmpty: true })
    .pipe(sourcemaps.init())
    .pipe(concat('scripts.min.js'))
    .pipe(uglify().on('error', function (err) {
      console.error('Erro no JS:', err.toString());
      this.emit('end');
    }))
    .pipe(sourcemaps.write('./'))
    .pipe(gulp.dest(paths.scripts.dest));
}

function watchFiles() {
  gulp.watch(paths.styles.watch, buildCss);
  gulp.watch(['assets/js/**/*.js', '!assets/dist/**'], scripts);
}

// Exports
exports.buildCss = buildCss;
exports.scripts = scripts;
exports.copyFonts = copyFonts;

// Build inicial executando a cópia limpa das fontes
const build = gulp.series(gulp.parallel(buildCss, scripts, copyFonts), watchFiles);
exports.default = build;