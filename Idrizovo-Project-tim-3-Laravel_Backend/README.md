CONTEXT:WEB APPLICATION FOR KUP IDRIZOVO
TASK:
Prison Visitation Management System – KPU Idrizovo
PERSONA: VISITOR (PUBLIC USER)
CRITICAL PRIORITY
US-V001: Double Registration & Verification Process

As a Visitor, I want to complete a two-step registration and email verification process, so that my account is secure and authenticated before I can book visitation requests.

Acceptance Criteria:

    System displays three language options (Macedonian/MK, Albanian/AL, English/ENG) on the public entry page; user selection persists across the session.
    Step 1: User submits email, phone number, first name, and last name via a registration form.
    Step 2: System sends a verification email to the submitted address containing a time-limited token (valid for 24 hours).
    User must click the email link or enter the token in the application to complete verification.
    Only verified users can access the booking interface.
    Database constraint: visitors.email_verified_at must be NULL until Step 2 is completed.
    Database constraint: visitors.phone_number field must be stored and validated as a valid format (e.g., international format).
    System logs all registration attempts (timestamp, email, IP address) for security audit purposes.
    If a user attempts to re-register with an existing email, the system displays a message: "An account with this email already exists."

US-V002: Inmate Unique ID Verification for Booking

As a Visitor, I want to enter an inmate's Unique ID twice to book a visit, so that I ensure I am booking for the correct inmate and the system confirms the inmate is currently incarcerated.

Acceptance Criteria:

    Booking form requires two separate text input fields for the inmate's Unique ID.
    System validates that both ID entries match; if not, displays error: "IDs do not match. Please try again."
    System queries the inmates table to verify the ID exists and inmate.status = 'active'.
    If the inmate status is NOT active (e.g., released, transferred, deceased), system displays: "This inmate ID is inactive or no longer incarcerated. Visits cannot be booked."
    System stores the verified inmate ID in the booking record (bookings.inmate_id).
    If the inmate does not exist in the database, system displays: "Inmate ID not found. Please verify and try again."
    Inmate security classification (open/semi-open/closed) is retrieved and must not restrict visitors at the database level (business logic to handle restrictions if needed).

US-V003: Automatic Approval for Immediate Family vs. Special Request for Friends

As a Visitor, I want to be classified as either "immediate family" (auto-approved) or "friend" (requires special request), so that I understand my approval status immediately or know to submit a formal request.

Acceptance Criteria:

    Booking form includes a dropdown field: "Relationship to Inmate" with options: Spouse, Parent, Child, Sibling, Close Relative (immediate family) or Friend, Colleague, Other (non-family).
    If visitor selects any "immediate family" relationship, the system automatically sets visitation_request.status = 'approved' without manual admin review.
    If visitor selects "friend" or "other," the system creates a special request record (friend_requests table) with status = 'pending' and requires administrator approval.
    Database constraint: friend_requests.expires_at = NOW() + 90 days (valid for exactly 3 months from submission).
    Special request approval record must include which admin user approved it and timestamp (admin_approval_by, admin_approved_at).
    If a special request expires, the visitor must resubmit a new request to continue booking visits.
    Immediate family approvals bypass the friend_requests table entirely.

US-V004: Booking Confirmation Code Generation

As a Visitor, I want to receive a unique confirmation code after I successfully book a visit, so that I have proof of my booking and can track my visitation.

Acceptance Criteria:

    Upon successful booking submission (after validation and approval), system generates a unique confirmation code (format: e.g., "VIS-XXXXXXXXXX" where X = alphanumeric).
    Confirmation code must be unique across all bookings (database unique constraint on bookings.confirmation_code).
    System stores the code in bookings.confirmation_code.
    Confirmation code is displayed on-screen immediately after successful booking.
    System sends the confirmation code via email to the visitor.
    Confirmation email includes: booking date/time, inmate name, facility location, house rules summary, and cancellation deadline.
    Confirmation code remains valid and associated with the booking for the entire duration (no expiration).

US-V005: Attendee Declaration (Number & Names)

As a Visitor, I want to declare the exact number of attendees and enter their names, so that facility staff can prepare for the visit and ensure accurate capacity planning.

Acceptance Criteria:

    Booking form includes a numeric field: "Number of Attendees" with a minimum of 1 and maximum of 15 (enforced by system validation and database constraint).
    For each attendee, system requires a text field for "First Name" and "Last Name."
    System displays dynamic form fields: if visitor enters "3 attendees," exactly 3 name-input pairs appear.
    All attendee names are required (no empty submissions).
    Database stores attendee list in a booking_attendees junction table with fields: booking_id, first_name, last_name, created_at.
    System validates total attendee count does not exceed visit capacity (max 15 per visit slot).
    Attendee names are displayed in the confirmation email and admin approval dashboard.

HIGH PRIORITY
US-V006: Booking Availability Constraints (24/7, Max 2 Per Month, Time Slots, Weekend/Weekday Groups)

As a Visitor, I want to see available visitation time slots that comply with facility scheduling rules (max 2 visits/month, 2-hour durations, 1 group on weekdays, 3 groups on weekends), so that I book visits within operational limits.

Acceptance Criteria:

    Booking interface displays a calendar showing all days of the current and next month.
    System allows bookings 24 hours per day, 7 days per week (no time-of-day restrictions on form submission).
    Database constraint: Each inmate can have a maximum of 2 bookings per calendar month (bookings.inmate_id + MONTH(booking_date) combination limited to 2).
    Each visitation slot is exactly 2 hours in duration (stored as bookings.start_time and bookings.end_time with 2-hour interval enforced in migration).
    Weekday scheduling (Monday–Friday): Maximum 1 visitation group per inmate per day.
    Weekend scheduling (Saturday–Sunday): Maximum 3 visitation groups per inmate per day.
    Database constraint: bookings.capacity_max = 15 (visitors per group, validated in booking logic).
    System retrieves available slots by querying:
        Total bookings for the inmate in the selected month (must be < 2).
        Total bookings for the inmate on the selected day (weekday max 1, weekend max 3).
        Total attendees across all bookings for the selected slot (must be ≤ 15).
    If all slots are full, system displays: "No available slots. Would you like to join the waitlist?" (see US-V007).
    Confirmation email lists the booking date, time range (2-hour window), and slot number.

US-V007: Waitlist Feature for Full Slots

As a Visitor, I want to join a waitlist if all visitation slots are full, so that I can be automatically assigned a slot if one becomes available within the visitation window.

Acceptance Criteria:

    If a visitor attempts to book a slot with no available capacity, system displays: "This slot is at capacity. Would you like to join the waitlist?"
    Clicking "Join Waitlist" creates a record in waitlist table with fields: visitor_id, inmate_id, preferred_date, preferred_time_slot, position, created_at, status = 'waiting'.
    Waitlist position is automatically calculated as the next sequential number for that inmate/date/time combination.
    If a booking is cancelled (see US-V009), system automatically checks the waitlist in FIFO order (first-in-first-out by position).
    System automatically converts the first waitlist entry to a booking with status = 'approved' and sends a confirmation email with confirmation code.
    If no booking slot opens within a pre-defined window (e.g., 30 days from waitlist request), the waitlist entry expires and is marked status = 'expired'.
    Visitors receive email notification when they are added to the waitlist (including their position).
    Visitors receive email notification if their waitlist position improves (e.g., moves from #3 to #2).
    Visitors can view their current waitlist position in their user dashboard.

US-V008: Item Declaration & Contraband Check Acknowledgment

As a Visitor, I want to declare items I am bringing to the visit and acknowledge that they will be checked for contraband, so that I understand facility security procedures and staff can prepare accordingly.

Acceptance Criteria:

    Booking form includes a text area: "Items I plan to bring to the visit."
    Below the text area, system displays a checkbox with text: "I acknowledge that all items will be checked by facility staff for contraband and security purposes. I understand items may be confiscated if they violate facility rules."
    Visitor must check the box to proceed with booking (validation error if unchecked).
    Declared items are stored in booking_items.declared_items (text field).
    Declared items are displayed to facility staff in the visit details screen (see US-E001).
    Confirmation email includes a summary of the declared items.
    System does NOT validate specific item types at this stage; validation occurs during physical contraband check (see US-E002).

US-V009: Cancellation Within 48-Hour Window

As a Visitor, I want to cancel a confirmed booking up to 48 hours before the scheduled visit, so that the slot can be released to other visitors or waitlist members.

Acceptance Criteria:

    Visitor dashboard displays all upcoming bookings with a "Cancel Booking" button.
    System calculates time until visit start: booking.start_time - NOW().
    If time remaining > 48 hours, the "Cancel Booking" button is enabled and displays: "Cancel (Deadline: [date/time])".
    If time remaining ≤ 48 hours, the "Cancel Booking" button is disabled and displays: "Cannot cancel—less than 48 hours until visit."
    Clicking "Cancel" displays a confirmation modal: "Are you sure? This action cannot be undone."
    Upon confirmation, system updates bookings.status = 'cancelled' and stores bookings.cancelled_at = NOW() and bookings.cancelled_by = 'visitor'.
    Cancellation is NOT a hard delete; the booking record remains in the database (audit trail).
    System sends a cancellation confirmation email.
    If a booking is cancelled and a waitlist exists for that slot, system triggers US-V007 (automatic waitlist promotion).

MEDIUM/LOW PRIORITY
US-V010: Anonymous Contact Form

As a Visitor, I want to submit an anonymous message to the facility, so that I can provide feedback or report concerns without revealing my identity.

Acceptance Criteria:

    Public website includes a "Contact" page accessible without login.
    Contact form includes:
        Text area for message (max 2000 characters).
        Dropdown for message type: Feedback, Complaint, Question, Other.
        Optional email field for facility to respond (marked "Optional").
        Checkbox: "Send a copy to my email" (only active if email provided).
    System does NOT require visitor account or login to submit the form.
    Messages submitted without an email are marked is_anonymous = true in contact_messages table.
    Messages submitted with an email are marked is_anonymous = false but no personal identifying info is tied to the message initially.
    Database stores: contact_messages.message_type, contact_messages.message_body, contact_messages.provided_email, contact_messages.is_anonymous, contact_messages.created_at, contact_messages.status = 'new'.
    Admin dashboard displays all contact messages (see US-A004).
    System does NOT auto-respond; admin must manually respond via email if the visitor provided their address.
    Confirmation message displayed to user: "Your message has been received. Thank you for your feedback."

US-V011: Multi-Language Site (MK, AL, ENG)

As a Visitor, I want to view the entire public website in Macedonian, Albanian, or English, so that I can understand all content and complete my booking in my preferred language.

Acceptance Criteria:

    Language toggle appears in the top navigation bar with flags or language codes: MK | AL | ENG.
    All public pages (home, facilities info, house rules, booking, contact) are fully translated into all three languages.
    Language selection is stored in visitors.preferred_language and persists across sessions after login.
    For non-logged-in users, language preference is stored in browser session/cookie.
    All system-generated messages (confirmation emails, error messages, waitlist notifications) are sent in the visitor's selected language.
    Database stores all translatable content (news, house rules, activities) with language-specific rows or a translation column structure (e.g., name_mk, name_al, name_en).
    Translations are complete and accurate (no missing fields in any language).

US-V012: Public Facility Information & House Rules

As a Visitor, I want to view authentic facility photos, location information, and official house rules, so that I can prepare for my visit and understand facility expectations.

Acceptance Criteria:

    Public website includes a "Facility Information" page with:
        Facility name, address, phone number, email.
        Google Maps embed showing facility location.
        Photo gallery with authentic facility images (e.g., visiting hall, common areas).
        Official "House Rules" document (downloadable PDF or displayed on-page).
    House Rules content includes (at minimum):
        Prohibited items list.
        Conduct expectations (no violence, disrespect, etc.).
        Dress code.
        Maximum visit duration.
        Security procedures.
    Photos and rules are editable by admin (see US-A005).
    All content is available in MK, AL, and ENG.
    House Rules are displayed prominently before booking completion.
    Confirmation email includes a summary of House Rules.

PERSONA: ADMINISTRATOR
CRITICAL PRIORITY
US-A001: Admin Dashboard – Request Management (Pending, Approved, Rejected)

As an Administrator, I want to view a centralized dashboard displaying all visitation requests with status filtering (pending, approved, rejected), so that I can manage friend requests and special visitations efficiently.

Acceptance Criteria:

    Admin login via email/password (or SSO if configured).
    Dashboard displays three tabs or filter buttons: "Pending Requests," "Approved," "Rejected."
    Each tab displays a table with columns:
        Visitor name and email.
        Inmate name and ID.
        Relationship type (immediate family or friend).
        Request submission date.
        Action buttons: "Approve," "Reject," "View Details."
    Clicking "View Details" displays:
        Full visitor profile (name, email, phone).
        Inmate information.
        Request reason or notes (if provided).
        Visitor's booking history with this inmate.
    "Approve" button changes request status to approved and updates friend_requests.approved_by = [current_admin_id] and friend_requests.approved_at = NOW().
    "Reject" button opens a modal requesting a rejection reason (text field), then sets status = 'rejected' and rejected_by = [current_admin_id] and rejected_at = NOW() and rejection_reason = [provided text].
    Rejection email is automatically sent to the visitor explaining the rejection reason.
    Dashboard shows pagination (default 25 per page, configurable).
    Admin can search by visitor name, email, or inmate ID.
    All request decisions are logged in an audit table (request_audit_log).

US-A002: Staff Profile Management & Role Assignment

As an Administrator, I want to create staff profiles and assign roles (Admin, Educator, Worker), so that staff members can access the system with appropriate permissions.

Acceptance Criteria:

    Admin panel includes a "Staff Management" section.
    Admin can add a new staff member by submitting:
        Email address (unique, validated).
        First name and last name.
        Role dropdown: "Administrator," "Educator (Воспитувач)," "Worker (Работник)".
        Temporary password (auto-generated and sent via email).
    System creates a staff table record with role field storing one of the three role values.
    Staff member must change the temporary password on first login.
    Role changes can be made by clicking "Edit" on the staff member's profile.
    Database constraint: staff.email is unique.
    Database constraint: staff.role is restricted to enum values ('admin', 'educator', 'worker').
    Admin can deactivate staff members (set staff.is_active = false) without deleting records (soft delete).
    Deactivated staff cannot log in; a login attempt displays: "Your account is inactive. Contact your administrator."
    Dashboard shows all staff members with columns: Name, Email, Role, Active Status, Last Login, Actions (Edit, Deactivate).
    Deactivated staff members remain visible in the dashboard but are marked as "Inactive."

US-A003: Visitation Audit Log – Admin Approval Recording

As an Administrator, I want the system to log which admin staff member approved each visitation request with a timestamp, so that I can maintain accountability and audit trail for all decisions.

Acceptance Criteria:

    Every visitation request approval (via US-A001 or auto-approval for immediate family) records:
        visitation_request_audit.admin_id (or NULL for auto-approval).
        visitation_request_audit.action = 'approved' or 'rejected' or 'auto_approved'.
        visitation_request_audit.action_timestamp = NOW().
        visitation_request_audit.visitation_request_id (foreign key).
        visitation_request_audit.notes (optional details about the decision).
    For auto-approved immediate family requests, system logs admin_id = NULL and action = 'auto_approved'.
    Admin dashboard includes an "Audit Log" section showing:
        Visitation request ID.
        Inmate name and ID.
        Visitor name.
        Action (Approved/Rejected/Auto-Approved).
        Admin staff member name (or "System" for auto-approvals).
        Timestamp.
    Audit logs are immutable (no edits or deletes after creation).
    Audit logs can be exported as CSV or PDF for compliance reporting.

US-A004: CMS – News, Activities, and Handmade Items Management

As an Administrator, I want to add, edit, and delete News, Activities, and Handmade Items in the CMS, so that I can keep the public website and visitor information up to date.

Acceptance Criteria:

    Admin panel includes three CMS sections: "News," "Activities," "Handmade Items."
    For each section, admin can perform:
        Create: Submit form with title, description, and optional image upload.
        Edit: Click "Edit" on an existing item to modify title, description, or image.
        Delete: Click "Delete" with a confirmation modal: "Are you sure? This action is permanent."
        Publish/Unpublish: Toggle button to control visibility on the public website.
    Database stores:
        cms_items.title (required, text).
        cms_items.description (required, text, max 5000 characters).
        cms_items.item_type (enum: 'news', 'activity', 'handmade_item').
        cms_items.image_url (optional, stored file path).
        cms_items.is_published (boolean, default false).
        cms_items.created_by (admin staff ID).
        cms_items.created_at (timestamp).
        cms_items.updated_by (admin staff ID for edits).
        cms_items.updated_at (timestamp).
    Each item has a language version: cms_items.language (MK, AL, ENG) so one "news" item can exist in three languages.
    Public website displays only published items (is_published = true).
    Admin dashboard shows all items (published and unpublished) with columns: Title, Type, Language, Published, Created By, Created Date, Actions.

US-A005: Facility Information & House Rules Management

As an Administrator, I want to edit facility information, upload facility photos, and update house rules, so that the public site always displays current and accurate information.

Acceptance Criteria:

    Admin panel includes a "Facility Information" section.
    Admin can edit:
        Facility name, address, city, postal code, country.
        Primary phone number and email.
        Visiting hours (if any time-based restrictions exist in future versions).
        GPS coordinates (for map embed).
    Admin can upload facility photos to a gallery with:
        File upload button (drag-and-drop or browse).
        Alt text field for accessibility.
        Display order (drag-to-reorder).
        Delete option for each photo.
    Admin can edit House Rules content:
        Rich text editor (supports bold, italic, lists, etc.).
        Translations for MK, AL, ENG.
        Preview before saving.
        PDF generation option (generate downloadable PDF from content).
    Database stores:
        facility.name, facility.address, facility.city, facility.postal_code, facility.country, facility.phone, facility.email, facility.gps_lat, facility.gps_lon.
        facility_photos.facility_id, facility_photos.image_url, facility_photos.alt_text, facility_photos.display_order, facility_photos.created_at.
        facility_rules.facility_id, facility_rules.content_mk, facility_rules.content_al, facility_rules.content_en, facility_rules.updated_at, facility_rules.updated_by.
    Changes are immediately reflected on the public website.
    All edits are logged in an audit table with admin name and timestamp.

HIGH PRIORITY
US-A006: IP Address Monitoring for Security Investigation

As an Administrator, I want to view IP addresses associated with booking requests, so that I can investigate and prevent fraudulent or suspicious booking activity.

Acceptance Criteria:

    Every booking submission records the visitor's IP address in bookings.visitor_ip_address.
    Every login attempt records the staff member's IP address in staff_login_audit.ip_address.
    Admin panel includes an "IP Address Monitoring" section (or integrated into the request dashboard).
    Admin can filter or search bookings by IP address.
    If multiple bookings from the same IP address are detected, system flags them as "Potential Duplicate/Fraud" (optional visual indicator).
    Admin can view a summary: "IP [x.x.x.x] - 5 bookings in the last 30 days."
    Clicking on the IP address shows all associated bookings with visitor names, inmate IDs, and booking dates.
    Admin can manually flag an IP address as "suspicious" or "blocked" (optional enforcement; not automated).
    Database stores: bookings.visitor_ip_address, staff_login_audit.ip_address, ip_address_flags.ip_address, ip_address_flags.flag_status, ip_address_flags.flagged_by, ip_address_flags.flagged_at.

US-A007: Manual Special Visitation Group Creation

As an Administrator, I want to manually create special visitation groups (e.g., for holidays or family events), so that I can override normal scheduling rules for approved facility events.

Acceptance Criteria:

    Admin panel includes a "Special Visits" section.
    Admin can create a new special visitation group by submitting:
        Inmate ID or selecting from a dropdown.
        Visitation date and time (start and end times, with 2-hour validation if needed).
        Group name or description (e.g., "New Year Celebration," "Family Reunion").
        Maximum attendees for this group (default 15, editable up to facility limit).
        Approval status (auto-approved, pending approval, etc.).
    System bypasses normal monthly (2 visits/month) and daily (1 weekday/3 weekend) limits for special groups.
    Database stores:
        special_visits.inmate_id, special_visits.visit_date, special_visits.start_time, special_visits.end_time, special_visits.description, special_visits.capacity, special_visits.status, special_visits.created_by, special_visits.created_at.
    Special visits are displayed in the public booking calendar with a distinct visual indicator (e.g., different color).
    Visitors can book special visits through the normal booking flow (they appear as available slots).
    Admin can edit or cancel special visits.
    Audit log records who created and modified special visits.

MEDIUM/LOW PRIORITY
US-A008: Dashboard Statistics & Reporting

As an Administrator, I want to view statistics and generate reports on bookings, visits, and facility usage, so that I can monitor operations and identify trends.

Acceptance Criteria:

    Admin dashboard includes a "Statistics" section displaying:
        Total bookings in the current month.
        Total visits executed (marked as confirmed by educator/worker).
        Cancellation rate (percentage of bookings cancelled vs. completed).
        Visitor retention (repeat visitors vs. new visitors).
        Waitlist utilization (number of visitors on waitlists).
        Most visited inmates (top 5).
        Peak visitation times (which days/times are most booked).
    Charts are visual (bar charts, line graphs, pie charts) for easy interpretation.
    Reports can be generated as PDF or CSV exports:
        Monthly Booking Report.
        Visitation Execution Report.
        Waitlist Report.
        Fraud/IP Investigation Report.
    Reports can be filtered by date range, inmate, or facility section.
    System stores raw report data (or calculates on-demand) without impacting live system performance.

PERSONA: EDUCATOR (Воспитувач) / WORKER (Работник)
CRITICAL PRIORITY
US-E001: Visitation Confirmation – Physical Execution Logging

As an Educator/Worker, I want to manually confirm in the system when a scheduled visit is physically executed, so that the facility has an accurate record of which visits actually took place.

Acceptance Criteria:

    Staff dashboard displays all scheduled visits for the current day, organized by time slot.
    Each visit card displays:
        Confirmation code.
        Inmate name and ID.
        Visitor name(s) and number of attendees.
        Declared items.
        Booking status (approved, confirmed, no-show, cancelled).
    Staff can click "Confirm Visit Execution" button on each visit.
    Clicking the button opens a modal with required fields:
        Actual Start Time (time picker, default = scheduled start time, editable).
        Actual End Time (time picker, default = scheduled end time, editable).
        Notes (optional text area for any incidents or observations).
        Checkbox: "All visitors accounted for."
        Checkbox: "Items checked for contraband." (see US-E002).
    System validates:
        Both times are filled and end time > start time.
        "All visitors accounted for" is checked.
        "Items checked for contraband" is checked (or contraband check is logged separately in US-E002).
    Upon confirmation, system updates bookings.status = 'confirmed' and stores:
        bookings.actual_start_time.
        bookings.actual_end_time.
        bookings.confirmed_by (staff member ID).
        bookings.confirmed_at = NOW().
        bookings.confirmation_notes.
    System records this action in an immutable audit log: booking_execution_log.booking_id, booking_execution_log.confirmed_by, booking_execution_log.confirmed_at.
    Visit execution records are immutable (no edits after confirmation, only appended notes if needed via amendments).
    If a visit ends early or is terminated, staff can log this via the "Notes" field (e.g., "Visit terminated at 1:45 PM due to visitor misconduct").

US-E002: Contraband Check Logging

As an Educator/Worker, I want to log the physical checking of items brought by visitors and record any contraband discovered, so that there is a permanent audit trail of security procedures and seized items.

Acceptance Criteria:

    On the visit confirmation screen (US-E001), there is a "Contraband Check" section.
    Staff can click "Log Contraband Check" or this is integrated into the visit confirmation flow.
    A form appears with:
        Declared items (pre-populated from US-V008).
        Checkboxes for each item: "Checked," "Cleared," "Seized," "Flagged."
        If "Seized" or "Flagged," a dropdown appears: Reason (e.g., "Prohibited Item," "Sharp Object," "Liquid Exceed Limit," "Suspicious Item").
        A notes field for additional details (e.g., "Found sharp object hidden in book").
    Staff submits the contraband check form.
    System creates a record in contraband_checks table with fields:
        booking_id, visitor_id, inmate_id, checked_by (staff ID), checked_at = NOW().
        item_description, item_status (cleared, seized, flagged), item_reason (if applicable), item_notes.
    If items are seized, system stores them in seized_items table:
        seizure_id, inmate_id, item_description, reason, seized_at, seized_by, status (stored, returned, destroyed), storage_location.
    Seized items can be marked as "returned to visitor" or "destroyed" later via admin panel.
    Contraband check records are immutable (no deletion).
    Both the declared items (from booking) and contraband check result are visible to admin and the original visitor via their account (showing what was seized).
    Email notification is sent to visitor if items are seized, explaining the reason and how to claim them.

US-E003: Immutable Visitation Records (No Hard Deletes)

As an Educator/Worker, I want all visitation records to be permanent and un-erasable, so that there is a complete audit trail for security, compliance, and investigation purposes.

Acceptance Criteria:

    No booking, visitation request, or contraband record can be hard-deleted (DELETE operation is forbidden at database and application level).
    All sensitive tables include soft-delete fields: deleted_at (timestamp, NULL = active, not NULL = deleted/archived).
    When a record is soft-deleted, the corresponding data is hidden from normal queries but remains in the database.
    Admin panel includes an "Archived Records" or "Soft Deleted Items" section to view soft-deleted entries (for compliance/investigation).
    All history tables (e.g., booking_execution_log, contraband_checks, request_audit_log) are append-only (INSERT only, no UPDATE or DELETE).
    Database constraints enforce: No direct DELETE statements on core tables (bookings, visitation_requests, contraband_checks, seized_items).
    Audit logs include:
        Every status change (e.g., pending → approved → confirmed).
        Every soft-delete with timestamp and user ID who performed the action.
        Every amendment or update to a record (original value, new value, timestamp, user ID).
    Backup strategy includes immutable record snapshots (e.g., daily backups, version control for key records).
    Documentation clearly states: "No booking or visitation record can be deleted; all data is permanent for legal compliance and security audits."

HIGH PRIORITY
US-E004: Staff Dashboard – Scheduled Visits View

As an Educator/Worker, I want to view all scheduled visits for my assigned section/day in a clear dashboard, so that I can prepare for visitations and manage facility resources.

Acceptance Criteria:

    After login, staff are directed to a dashboard showing:
        Current date/time.
        "Today's Visits" section displaying all scheduled visits for the current day, organized by time slot (e.g., 10:00–12:00, 12:00–14:00, 14:00–16:00).
        Each visit card shows: Inmate name/ID, visitor name(s), attendee count, confirmation code, declared items, status (scheduled, confirmed, no-show, cancelled).
    Staff can filter by:
        Inmate section/unit (if facility has multiple sections: open, semi-open, closed).
        Time slot.
        Visit status.
    Staff can click "View Details" on a visit to see:
        Full visitor information.
        Complete attendee list with names.
        Declared items.
        Any previous notes or incidents from prior visits with the same visitor/inmate.
        Visitation request approval date and approver name.
    "Upcoming Visits" section shows the next 7 days' bookings.
    Cancellation notices are highlighted (e.g., red background) for cancelled visits.
    Confirmed visits are marked with a checkmark or green status indicator.

US-E005: No-Show & Absence Recording

As an Educator/Worker, I want to record when a visitor does not show up for a scheduled visit, so that the facility can track reliability and patterns.

Acceptance Criteria:

    On the staff dashboard, if a scheduled visit time has passed and the visit has NOT been confirmed (status ≠ confirmed), staff can click "Mark as No-Show."
    Clicking "Mark as No-Show" displays a confirmation modal: "This visitor did not arrive. Confirm?"
    Upon confirmation, system updates bookings.status = 'no_show' and stores:
        bookings.no_show_recorded_by (staff ID).
        bookings.no_show_recorded_at = NOW().
    System sends an email to the visitor: "Your scheduled visit on [date] was marked as not attended. If you would like to reschedule, [booking link]."
    A "No-Show" record is logged in booking_execution_log as append-only (immutable).
    Admin dashboard can filter bookings by "No-Show" status and generate "No-Show Report" (visitor reliability metrics).
    Optional: If a visitor accumulates 3+ no-shows in 6 months, system flags them for admin review (optional threshold-based alert).

SYSTEM-WIDE ARCHITECTURE
CRITICAL PRIORITY
US-SYS001: Unique Inmate ID Management (No ID Reuse Across Incarcerations)

As a System, I enforce that every inmate is assigned a completely unique ID that cannot be reused from a previous incarceration, so that the system never confuses inmates and maintains data integrity.

Acceptance Criteria:

    Inmate records are created in the inmates table with a unique identifier (inmate_id, primary key, auto-incremented or UUID).
    A separate inmate_numbers table stores historical inmate numbers with fields:
        inmate_number (text, the "name" or display ID given to the inmate, e.g., "INM-001-2023").
        inmate_id (foreign key to inmates table).
        incarceration_period_id (foreign key, linking to which incarceration this number belongs to).
        assigned_date, released_date.
    Database constraint: inmate_numbers.inmate_number is unique across ALL time (no reuse).
    When an inmate is released and later re-arrested, a new inmate_id is created (new row in inmates table).
    The previous inmate number is marked as expired/archived and cannot be used again.
    If a booking is submitted with a released inmate's number, the system displays: "This inmate ID is inactive or no longer incarcerated."
    Inmate status is tracked in inmates.status (enum: 'active', 'released', 'transferred', 'deceased', 'inactive').
    System queries check inmates.status = 'active' for visitation eligibility (see US-V002).

US-SYS002: Security Classification Support

As a System, I capture and respect inmate security classifications (open, semi-open, closed sections), so that facility operations can enforce section-specific rules if needed.

Acceptance Criteria:

    inmates table includes a security_classification field (enum: 'open', 'semi_open', 'closed').
    Facility sections are defined in a facility_sections table:
        section_id, section_name (e.g., "Block A - Open Section").
        security_level (enum: 'open', 'semi_open', 'closed').
        capacity, capacity_available.
    When creating an inmate record, admin specifies the security classification.
    Staff dashboard can filter inmates by section/classification.
    Booking system retrieves inmate classification but does NOT restrict visitors at the database level (business logic layer handles restrictions if facility policy requires them).
    Reports can be generated by security classification (e.g., "Visitations by Section").
    Database constraint: inmates.security_classification is restricted to enum values.

SUMMARY TABLE – USER STORIES BY PRIORITY & PERSONA
Priority	Persona	Story ID	Title
CRITICAL	Visitor	US-V001	Double Registration & Verification
CRITICAL	Visitor	US-V002	Inmate Unique ID Verification
CRITICAL	Visitor	US-V003	Family Auto-Approval vs. Friend Requests
CRITICAL	Visitor	US-V004	Booking Confirmation Code
CRITICAL	Visitor	US-V005	Attendee Declaration
CRITICAL	Administrator	US-A001	Request Management Dashboard
CRITICAL	Administrator	US-A002	Staff Profile & Role Management
CRITICAL	Administrator	US-A003	Visitation Audit Log
CRITICAL	Administrator	US-A004	CMS (News, Activities, Items)
CRITICAL	Administrator	US-A005	Facility Info & House Rules
CRITICAL	Educator/Worker	US-E001	Visitation Confirmation Logging
CRITICAL	Educator/Worker	US-E002	Contraband Check Logging
CRITICAL	Educator/Worker	US-E003	Immutable Records (No Hard Deletes)
CRITICAL	System	US-SYS001	Unique Inmate ID Management
CRITICAL	System	US-SYS002	Security Classification Support
HIGH	Visitor	US-V006	Booking Availability & Constraints
HIGH	Visitor	US-V007	Waitlist Feature
HIGH	Visitor	US-V008	Item Declaration & Contraband Acknowledgment
HIGH	Visitor	US-V009	Cancellation (48-Hour Window)
HIGH	Administrator	US-A006	IP Address Monitoring
HIGH	Administrator	US-A007	Special Visitation Groups
HIGH	Educator/Worker	US-E004	Staff Dashboard
HIGH	Educator/Worker	US-E005	No-Show Recording
MEDIUM/LOW	Visitor	US-V010	Anonymous Contact Form
MEDIUM/LOW	Visitor	US-V011	Multi-Language Site
MEDIUM/LOW	Visitor	US-V012	Public Facility Information
MEDIUM/LOW	Administrator	US-A008	Statistics & Reporting

CONSTRAINS:TASKS NOT ALLOWED TO MULTIPLAY THE TASKS AND ECT.

TASK:SUMMERASE THIS AND SEND IT TO ME AS A TXT FILE
