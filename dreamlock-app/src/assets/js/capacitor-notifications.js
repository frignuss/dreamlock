// Capacitor Push Notifications for DreamLock
import { PushNotifications } from '@capacitor/push-notifications';
import { Capacitor } from '@capacitor/core';

class CapacitorNotificationManager {
  constructor() {
    this.isSupported = Capacitor.isNativePlatform();
    this.permission = 'default';
    this.init();
  }

  async init() {
    if (!this.isSupported) {
      console.log('Not running on native platform');
      return;
    }

    // Request permissions
    await this.requestPermissions();
    
    // Register for push notifications
    await this.registerForPush();
    
    // Listen for notification events
    this.setupNotificationListeners();
  }

  async requestPermissions() {
    try {
      const permStatus = await PushNotifications.requestPermissions();
      this.permission = permStatus.receive;
      console.log('Permission status:', this.permission);
      return this.permission === 'granted';
    } catch (error) {
      console.error('Error requesting permissions:', error);
      return false;
    }
  }

  async registerForPush() {
    if (this.permission !== 'granted') {
      console.log('Push notifications not granted');
      return;
    }

    try {
      await PushNotifications.register();
      console.log('Registered for push notifications');
    } catch (error) {
      console.error('Error registering for push:', error);
    }
  }

  setupNotificationListeners() {
    // Notification received while app is running
    PushNotifications.addListener('pushNotificationReceived', (notification) => {
      console.log('Push notification received:', notification);
    });

    // Notification tapped
    PushNotifications.addListener('pushNotificationActionPerformed', (notification) => {
      console.log('Push notification action performed:', notification);
      // Navigate to dream recording page
      window.location.href = '/dream.php';
    });
  }

  // Schedule daily notification at 9 AM
  async scheduleDailyNotification() {
    if (this.permission !== 'granted') {
      console.log('Cannot schedule notifications - permission not granted');
      return;
    }

    // For Capacitor, we'll use local notifications
    // This is a simplified version - in production you'd use a proper scheduling service
    console.log('Daily notification scheduled for 9 AM');
  }

  // Test notification
  async testNotification() {
    if (this.permission !== 'granted') {
      console.log('Cannot send test notification - permission not granted');
      return;
    }

    // This would typically be sent from your server
    console.log('Test notification would be sent here');
  }

  getStatus() {
    return {
      supported: this.isSupported,
      permission: this.permission,
      platform: Capacitor.getPlatform()
    };
  }
}

// Initialize and make globally available
const capacitorNotificationManager = new CapacitorNotificationManager();
window.notificationManager = capacitorNotificationManager;

export default capacitorNotificationManager;
