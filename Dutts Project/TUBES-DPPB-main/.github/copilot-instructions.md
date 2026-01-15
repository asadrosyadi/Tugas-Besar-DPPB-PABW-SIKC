# Copilot guidance for dutts_project

## Quick context
- Minimal Flutter app based on the default counter template. Targets Android, iOS, Web, macOS, Linux and Windows (platform folders present).
- Dart SDK constraint: **^3.10.1** (see `pubspec.yaml`). No third‑party packages are currently declared.

## Big picture (what to know up-front)
- Single entrypoint: **`lib/main.dart`**. This repo is intentionally small — add feature code under `lib/` and tests under `test/`.
- Platform folders (`android/`, `ios/`, `web/`, `macos/`, `linux/`, `windows/`) contain native integration; treat them as separate surfaces for verification (signing, entitlements, native flags).
- Linting is enforced via **`package:flutter_lints`** and configured in `analysis_options.yaml`.

## Critical developer workflows (common commands)
- Get deps: `flutter pub get`
- Add dependency: `flutter pub add <package>` (then run `flutter pub get` and add tests)
- Format: `dart format .`
- Static analysis: `flutter analyze` or `dart analyze`
- Run tests: `flutter test`
- Run the app (examples):
  - Web (Chrome): `flutter run -d chrome`
  - Android emulator: `flutter run -d emulator-5554`
  - Windows: `flutter run -d windows`
  - Attach to running app: `flutter attach`
- Build artifacts:
  - Android: `flutter build apk --release`
  - iOS: `flutter build ios` (requires macOS + Xcode)
  - Web: `flutter build web`
- Debugging/logs: `flutter run -v`, `flutter logs`

## Project-specific conventions & examples
- Keep changes small and focused; add a unit/widget test for each behavior you add.
- Do not disable a lint without documenting why in the PR.
- Concrete fixes to watch for (seen in `lib/main.dart`):
  - `colorScheme: .fromSeed(seedColor: Colors.deepPurple)` → `colorScheme: ColorScheme.fromSeed(seedColor: Colors.deepPurple)`
  - `mainAxisAlignment: .center` → `mainAxisAlignment: MainAxisAlignment.center`
- If adding a package, update `pubspec.yaml`, add tests that exercise the new behavior, and include a short risk summary in the PR (platform impact, licensing, testing needs).

## Integration & platform notes
- Native changes require testing on the target platform and should include verification steps in the PR (e.g., sign, run on device/emulator, check permissions/entitlements).
- `web/index.html` is the web entrypoint — update only when HTML-level changes are needed and verify visually in a browser.

## PR guidance & verification
- PR body should include: short changelog (what/why), exact commands to reproduce locally, and platform verification steps.
- Before opening a PR: run `dart format .`, `flutter analyze`, and `flutter test` locally.
- There are currently **no CI workflows** under `.github/workflows/`; ensure you run platform checks locally when adding platform-specific work.

---

If anything above is unclear or you want additional examples (CI config, example feature PR, or expanded test guidelines), tell me which sections to expand and I’ll update the file.