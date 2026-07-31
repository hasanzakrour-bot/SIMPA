# SIMPA Mobile

The installer creates this Expo Router project and applies the SIMPA mobile source overlay.

1. Copy `.env.example` to `.env`.
2. Replace `192.168.1.10` with the Windows machine LAN IP. A physical phone cannot use `localhost` to reach Docker on the computer.
3. Run `npm start` for Expo Go or a development build.
4. Run `./build-android-apk.ps1` after authenticating with an Expo account to produce a preview APK through EAS.
