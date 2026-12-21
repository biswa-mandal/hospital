# LifeSpring admin and doctor portals

## First sign-in

The local `hospital_db` database already has both portal updates. Only patients need email delivery to sign in. Each email belongs to one account. If you already have an administrator account, skip steps 2 and 3.

1. Start MySQL and the web server in Laragon.
2. Open PowerShell in the project folder and run the following command.

   ```powershell
   php database/create_admin.php
   ```

3. Enter an unused email address that you control. The command prints the new administrator password once. Store it privately.
4. Open [LifeSpring](http://localhost/hospital/index.php), choose **Login → Admin**, enter the administrator email and password and select **Log in** to open the admin dashboard. Google is offered only on the patient registration form.
5. Open **Admin Profile**, enter the generated password as the current password, and choose a new password. Saving the profile ends other sessions for that administrator.
6. Check the sample contact information under **Hospital Settings** before sharing the site.

The setup command runs only in a terminal. It creates a new account and never promotes an existing patient. A signed-in administrator can also return from **View Website** using the **Admin Portal** link.

## Google sign-in

Set `google_client_id` and `google_client_secret` in the array returned by `config.local.php` in the project root. Keep this file private. The server environment variables `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET` take precedence. The default redirect URI is `http://localhost/hospital/pages/google_auth.php`. Set `GOOGLE_REDIRECT_URI` if you use another address.

## Patient email verification

User and doctor registration saves the account without sending a code. The registration popup confirms success and offers **Log in**. Only **Login → User** and returning Google patients need a six-digit email code. Doctors and administrators go directly to their respective dashboards after password verification.

The sender and recipient are different settings. LifeSpring always sends the code to the account email from the database. The hospital can use one Gmail sender for all patients.

1. Enable 2-Step Verification on the hospital's Gmail account and create a [Google App Password](https://myaccount.google.com/apppasswords).
2. In `config.local.php`, set `gmail_address` to the sender address and `gmail_app_password` to its 16-character Google App Password. You can also set `GMAIL_ADDRESS` and `GMAIL_APP_PASSWORD` in the server environment. Keep the app password private and leave the local file out of version control.
3. Sign in as a patient and check the registered inbox for a six-digit code. If the verification popup is already open, choose **Send code**.

Both initial sends and resends read the recipient from `register.email`. If Gmail cannot accept the message, sign-in stays pending. Check the masked email in the popup to make sure the registered address is correct.

Each code lasts up to five minutes. Request a replacement after one minute. The new code replaces the previous one. Five wrong entries or 15 minutes without completing verification require a fresh login.

## Setting up a doctor

Verify the doctor's identity and email before granting access to bookings. In **Admin → Manage Doctors**, choose the option that fits the doctor.

- **Existing listing without an account** — Choose **Set up login** on the listing. Enter a unique email and password, then select **Save doctor**. The listing keeps its ID and appointments.
- **Generated local doctor login** — Addresses ending in `@lifespring.test` are local login names. The six original doctors can sign in on the Laragon computer using their shared demo password. Set a different password of at least eight characters for each doctor before using the site with real patients or from another device.
- **Existing listing with a separately registered doctor account** — Choose **Link doctor account** on the listing and enter the registered doctor email. The doctor keeps their password.
- **New doctor** — Choose **Add doctor**, complete the professional details and enter an email and password. Saving creates the listing and login together.
- **Change login details** — Choose **Edit** and update the email or set a new password. An empty password field keeps the current one. Changing either login detail signs the doctor out of previous sessions.

The doctor chooses **Login → Doctor**, enters the login email and password, and selects **Log in** to open the [doctor dashboard](http://localhost/hospital/pages/doctor_dashboard.php). No email code is sent.

For the original six accounts on this computer, the Windows user who set them up can double-click `database\show_doctor_passwords.cmd` to view the initial passwords privately. This reads the encrypted local file `%LOCALAPPDATA%\LifeSpring\doctor-logins.protected`. Share each password only with its intended doctor. Delete that file once the passwords have been handed over securely. Later password changes are not stored in that file.

Doctors can also choose **Register → Doctor** themselves. If the hospital already lists them, they should ask an administrator to link that listing before saving a new profile. Otherwise, they can complete **My Profile** and wait for hospital activation. Doctors can edit their public name, department, qualification, experience, consultation fee, schedule and photo there.

## Reviewing bookings

Every booking starts as **Pending**. Only the assigned doctor can approve it in **Booking Requests**. Approval records the account and time, moves the visit to **My Schedule**, and makes the confirmation slip available on the patient's **Status** page. Choosing **Decline** sets the status to **Cancelled**. A confirmed visit can be marked **Completed** after the consultation. **All Appointments** lets doctors search their own bookings by patient, date and status.

## Everyday admin use

- **Manage Appointments** allows you to search by booking code, doctor, patient or department. Administrators can cancel pending or confirmed visits and mark confirmed visits as completed. A pending request for an unlinked doctor needs a doctor account before anyone can approve it.
- **Manage Departments** lets you add and rename departments. Select a doctor's name to change their assignment. Deactivating a doctor or department removes them from new bookings. Existing visits keep their current status.
- **Manage Patients** lists registered patient accounts. Choose a name to see visit history. Age, gender and phone come from each booking because someone can book for another person. Older accounts with unknown registration dates are excluded from dated registration reports.
- **Contact Messages** lets you search, read and delete messages. Deletion is permanent. This portal does not send email replies.
- **Reports & Analytics** uses visit dates for appointments and account creation dates for registrations. Choose a date range, click **Show report**, then download CSV or print to PDF. Keep reports containing patient information private.

## Installing on another local copy

Use PHP 8.3 with mysqli, mbstring, OpenSSL and GD, MySQL 8, and a writable assets folder. Run `composer install` in the project folder for PHPMailer. Back up the database before upgrading a different installation. The SQL files are one-time upgrades, not a full database dump.

- Apply `database/account_appointments.sql` only to the original schema that still has the unique username index and lacks appointments.user_id.
- Apply `database/admin_portal.sql` once to a database that has the account update and does not yet have portal tables.
- Apply `database/doctor_dashboard.sql` once after the admin portal upgrade. This adds the doctor account link and appointment approval fields. Existing bookings keep their current status.
- Apply `database/doctor_login.sql` once after the dashboard upgrade. It adds the email and password hash to doctor profiles and copies credentials for already linked accounts. Unlinked doctors need **Set up login** or **Link doctor account**.
- Optionally, `php database/create_doctor_logins.php` creates active doctor accounts with individual random passwords for listings that have no login details. Run it from the project folder in a private terminal. It prints initial passwords once, skips existing accounts and leaves appointment IDs intact. It does not update the encrypted file for the original six accounts.
- The application expects the path `/hospital/` and uses India Standard Time for appointment schedules.

