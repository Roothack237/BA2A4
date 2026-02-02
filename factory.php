
<?php 

interface Notification {
    public function send();
}

class EmailNotification implements Notification {
    public function send() {
        return "Sending Email Notification";
    }
}

class SMSNotification implements Notification {
    public function send() {
        return "Sending SMS Notification";
    }
}

class NotificationFactory {
    public static function create($type) {
        return match($type) {
            'email' => new EmailNotification(),
            'sms' => new SMSNotification(),
            default => throw new Exception("Invalid notification type")
        };
    }
}

$email = NotificationFactory::create('email');
$sms = NotificationFactory::create('sms');

echo $email->send();
echo "\n";
echo $sms->send();



?>