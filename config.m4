dnl config.m4 for extension h3

PHP_ARG_WITH([h3],
  [for h3 support],
  [AS_HELP_STRING([[--with-h3[=DIR|bundled]]],
    [Include h3 support. DIR is the prefix of an installed H3 library, "bundled" compiles the H3 sources shipped in h3lib/ into the extension])])

if test "$PHP_H3" = "bundled"; then
  AC_MSG_CHECKING([for h3 files])
  AC_MSG_RESULT([bundled in h3lib/])

  H3_BUNDLED_SOURCES="h3lib/lib/algos.c \
    h3lib/lib/area.c \
    h3lib/lib/baseCells.c \
    h3lib/lib/bbox.c \
    h3lib/lib/cellsToMultiPoly.c \
    h3lib/lib/directedEdge.c \
    h3lib/lib/faceijk.c \
    h3lib/lib/h3Assert.c \
    h3lib/lib/h3Index.c \
    h3lib/lib/iterGosper.c \
    h3lib/lib/iterators.c \
    h3lib/lib/latLng.c \
    h3lib/lib/linkedGeo.c \
    h3lib/lib/localij.c \
    h3lib/lib/mathExtensions.c \
    h3lib/lib/polyfill.c \
    h3lib/lib/polygon.c \
    h3lib/lib/vec2d.c \
    h3lib/lib/vertex.c"

  PHP_NEW_EXTENSION(h3, h3.c $H3_BUNDLED_SOURCES, $ext_shared,, [-I@ext_srcdir@/h3lib/include -I@ext_srcdir@/h3lib/include/h3 -DBUILDING_H3=1])
  PHP_ADD_BUILD_DIR([$ext_builddir/h3lib/lib])
  PHP_ADD_LIBRARY(m, 1, H3_SHARED_LIBADD)
  PHP_SUBST(H3_SHARED_LIBADD)
elif test "$PHP_H3" != "no"; then
  SEARCH_PATH="/usr/local /usr"
  SEARCH_FOR="/include/h3/h3api.h"

  AC_MSG_CHECKING([for h3 files])

  if test -r $PHP_H3/$SEARCH_FOR; then
    LIBH3_DIR=$PHP_H3
  else
    for i in $SEARCH_PATH ; do
      if test -r $i/$SEARCH_FOR; then
        LIBH3_DIR=$i
        AC_MSG_RESULT(found in $i)
      fi
    done
  fi

  if test -z "$LIBH3_DIR"; then
    AC_MSG_RESULT([not found])
    AC_MSG_ERROR([Could not find $SEARCH_FOR])
  fi

  PHP_ADD_INCLUDE($LIBH3_DIR/include)

  LIBNAME=h3
  LIBSYMBOL=edgeToVertexes

  PHP_CHECK_LIBRARY($LIBNAME, $LIBSYMBOL,
  [
    PHP_ADD_LIBRARY_WITH_PATH($LIBNAME, $LIBH3_DIR/$PHP_LIBDIR, H3_SHARED_LIBADD)
  ],[
    AC_MSG_ERROR([$LIBNAME check error: $LIBSYMBOL symbol not found])
  ],[
    -L$LIBH3_DIR/$PHP_LIBDIR -lm
  ])

  PHP_NEW_EXTENSION(h3, h3.c, $ext_shared)
  PHP_SUBST(H3_SHARED_LIBADD)
fi
