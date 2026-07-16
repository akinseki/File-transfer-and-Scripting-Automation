# AGENTS.md

## Cursor Cloud specific instructions

### Repository state

As of this writing, the `main` branch contains **no application code, dependency
manifests, build tooling, or runnable services** — only `README.md` and this
file. There is nothing to install, build, run, or test yet.

- There is no package manager manifest (`package.json`, `requirements.txt`,
  `composer.json`, `go.mod`, etc.), no setup scripts, no `docker-compose`, no
  `Makefile`, and no `.cursor/environment.json`.
- The startup update script is therefore a no-op. Once real application code and
  a dependency manifest are added, update the SetupVmEnvironment update script to
  install those dependencies (e.g. `npm install`, `pip install -r
  requirements.txt`) and document how to run/lint/test/build the app here.

### Available runtimes (base image)

`node` (v22), `npm`, `python3` (3.12), and `go` (1.22) are preinstalled. `docker`
and `php` are not installed by default.

### Note on other branches

An unmerged branch (`origin/cursor/dashboard-and-pending-users-7ba4`) contains a
single WordPress "Estate API" dashboard hotfix PHP file
(`estate-dashboard-hotfix.php`). It is a drop-in snippet for an external
WordPress plugin, not a standalone runnable app, and requires an external
WordPress + MySQL install that is not part of this repository.
