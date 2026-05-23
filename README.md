# SaaS Subscription Platform (Laravel)

A simple yet extensible **SaaS subscription management platform** built with Laravel.  
Includes authentication, plan management, subscription flow (with fake payment), and a clean minimal dashboard UI.

---

## Features

### Authentication
- Manual login, register, logout flow via `AuthController`
- Session-based authentication using Laravel's built‑in `auth` guard
- Protected routes (`middleware('auth')`)

### Subscription Billing Flow
- Users can subscribe to available plans
- Simulated payment flow (no real gateway)
- Automatic subscription creation after successful payment
- Expiration date dynamically computed based on plan interval:
```php
  $expiresAt = $plan->interval === 'yearly'
? now()->addYear()
: now()->addMonth();
  
 Plan Management
CRUD for subscription plans
Each plan includes:
name
description
price
interval — monthly / yearly
“Subscribe” CTA button displayed in plan list

 Dashboard
Display active subscriptions and billing stats
Clean UI components:
Stats row / boxes
Subscription cards
Big CTA purchase button
Shared layout via layouts/app.blade.php

 Tech Stack
PHP & Laravel
Blade Templates
MySQL / SQLite
CSS minimal custom styling

 Data Model Overview
users
Authentication handled via Laravel’s session guard


plans
Column	        Type		Description
name	        string		Plan name
description	text		Description text
price		decimal	Plan 	price
interval	enum		monthly or yearly


subscriptions
Column		Type		Description
user_id		foreign		Related user
plan_id		foreign		Related plan
status		string		active / cancelled
started_at	datetime	When subscription started
expires_at	datetime	End date


payments
Column		Type		Description
user_id		foreign		Related user
amount		decimal		Payment amount
status		string		success / failed
paid_at		datetime	Transaction timestamp

---

Relations
// User.php
public function subscriptions()
{
return $this->hasMany(Subscription::class);
}

// Plan.php
public function subscriptions()
{
return $this->hasMany(Subscription::class);
}

---

Route Summary
Endpoint		Method		Controller / View		Middleware
/register		GET/POST	AuthController			guest
/login			GET/POST	AuthController			guest
/logout			POST		AuthController			auth
/dashboard		GET		DashboardController		auth
/plans			GET		PlanController@index		auth
/plans/create		GET		PlanController@create		auth
/plans			POST		PlanController@store		auth
/subscribe/{planId}	GET		SubscriptionController@checkout	auth
/subscribe/{planId}	POST		SubscriptionController@process	auth

SETUP

Update your .env with correct database credentials.
# Run migrations
php artisan migrate

# Serve locally
php artisan serve

Application will be available at

http://127.0.0.1:8000

---

Important Notes

Payment processing is simulated (no real gateway integration).
Payment::$fillable includes user_id to avoid MassAssignmentException.
Dashboard uses subscriptions() relation for users (supports multiple plans).

---

License
This project is open-sourced under the MIT License.

---

Author
Developed by Adnan — Laravel Developer & Software Engineering Student.
Focused on building clean, minimal, and scalable SaaS tools.

