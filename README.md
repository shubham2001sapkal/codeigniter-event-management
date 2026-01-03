# Event Registration System

A CodeIgniter 3 project for event registration management.

## What it does

- Admins can create events and add custom form fields
- Set how many people from each role can attend
- Approval system with multiple levels
- Users register for events
- If event is full, users go to waitlist

## Setup

1. Put files in your web server folder (htdocs or www)
2. Import the database.sql file
3. Edit application/config/database.php with your MySQL details
4. Update base_url in application/config/config.php
5. Open in browser

## Test Accounts

All passwords are: password

- Admin: admin@example.com
- Employee: emp1@example.com  
- Manager: manager@example.com
- Director: director@example.com

## How it works

**Quotas:** When someone registers, the system checks if there's space for their role. If full, they go to waitlist. Only approved registrations count.

**Approvals:** Admin sets who needs to approve (like Manager then Director). They must approve in order. Last approval makes it final.

**Forms:** Admin can add extra fields when creating events (text, email, number, dropdown). Users fill these when registering.

