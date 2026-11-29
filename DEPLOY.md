# Deploy — Docker

Overlay `cloud/docker`. One image, port 8000.

```bash
docker compose up --build        # http://localhost:8000
docker build -t web-php-slim .
```

## Publish

The platform deploys a release by publishing its image. `platform.toml` declares the target:

```toml
[[deploy.targets]]
name = "docker"
kind = "docker"
run_by = "github_actions"
workflow = "deploy.yml"
image = "ghcr.io/<owner>/<repo>"
```

`action-platform deploy <scope>` starts `.github/workflows/deploy.yml` on the release tag with `version` and `registry`. The workflow builds the `Dockerfile` and pushes `ghcr.io/<owner>/<repo>:<version>` with the repository's `GITHUB_TOKEN`; the platform then checks that the registry holds the tag. No registry credential reaches the platform.

The platform asks GHCR anonymously, which works for a public package. For a private one, give the target a `token` that can read packages (or set `AP_DOCKER_TOKEN`).

Run the image anywhere that pulls from GHCR: Dokploy, ECS, Fly, a VPS.
