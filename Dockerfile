# Two stages, the same shape for every language: the build image assembles the app with ap-build,
# the runtime image runs it. The app serves HTTP on $PORT.
# The language version: every build/runtime image exists per version (see actionplatform/images-base versions.json).
ARG PHP_VERSION=8.5
FROM ghcr.io/actionplatform/build-php:${PHP_VERSION} AS build
WORKDIR /w
COPY . .
RUN AP_ARCH=$(case "$(uname -m)" in aarch64|arm64) echo arm64 ;; *) echo x86_64 ;; esac) AP_ARTIFACTS=/out ap-build package

FROM ghcr.io/actionplatform/runtime-php:${PHP_VERSION}
WORKDIR /app
COPY --from=build /out /app
ENV PORT=8000
EXPOSE 8000
ENTRYPOINT ["/app/bootstrap"]
