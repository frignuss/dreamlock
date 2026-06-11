const config = {
  appId: 'com.dreamlock.app',
  appName: 'DreamLock',
  webDir: 'src',
  server: {
    androidScheme: 'https'
  },
  plugins: {
    PushNotifications: {
      presentationOptions: ["badge", "sound", "alert"]
    }
  }
};

module.exports = config;
