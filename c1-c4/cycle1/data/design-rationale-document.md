# Design Rationale Document

Prepared by:

- Esra Karakecili (kara0268)
- Thi Thanh Truc Ton (ton0005)
- Manzarul Islam (isla107)
- Chinie Dimacquiat (dima0050)

## Document Sections

- [I. PACT Analysis](#i-pact-analysis)
- [II. User Personas](#ii-user-personas)
- [III. User Flows](#iii-user-flows)
- [IV. Site Map](#iv-site-map)
- [V. Wireframes & Design Principles Discussion](#iv-wireframes)

---

## I. PACT Analysis

<!-- Insert PACT Analysis here by replacing the img src link -->
   <details open>
       <summary>PACT Analysis</summary>
       <img src="../imgs/pact-analysis/pact-analysis.png" style="border: solid black 1px">
   </details>

## II. User Personas

<!-- Insert Persona 1 here by replacing the img src link -->
   <details open>
       <summary>Persona 1. Artist</summary>
       <img src="../imgs/user-persona/persona-1.png" style="border: solid black 1px">
   </details>

<!-- Insert Persona 2 here by replacing the img src link -->
   <details open>
       <summary>Persona 2. Artist</summary>
       <img src="../imgs/user-persona/persona-2.png" style="border: solid black 1px">
   </details>

<!-- Insert Persona 3 here by replacing the img src link -->
   <details open>
       <summary>Persona 3. Casual Visitor</summary>
       <img src="../imgs/user-persona/Casual-visitor-persona.png" style="border: solid black 1px">
   </details>

<!-- Insert Persona 4 here by replacing the img src link -->
   <details open>
       <summary>Persona 4. Admin</summary>
       <img src="../imgs/user-persona/admin-persona.png" style="border: solid black 1px">
   </details>

## III. User Flows

<!-- Insert User Flow 1 here by replacing the img src link -->
   <details open>
       <summary>User Browse Listing</summary>
       <img src="../imgs/user-flow/user-browse-listing.png" style="border: solid black 1px">
   </details>

<!-- Insert User Flow 2 here by replacing the img src link -->
   <details open>
       <summary>Admin Verifies User</summary>
       <img src="../imgs/user-flow/user-flow-admin-verifies-user.png" style="border: solid black 1px">
   </details>

<!-- Insert User Flow 3 here by replacing the img src link -->
   <details open>
       <summary>User Submit Art Entry</summary>
       <img src="../imgs/user-flow/Submit-Art-Entry.png" style="border: solid black 1px">
   </details>

## IV. Site Map
<details open>
       <summary>Site Map</summary>
       <img src="../imgs/site-map/site-map.jpeg" style="border: solid black 1px">
   </details>

## V. Wireframes

### Wireframes by kara0268

<!-- Insert wireframe 1 here by replacing the img src link -->
   <details open>
       <summary>Manage Users - Desktop</summary>
       <img src="../imgs/wireframes/wireframe-admin-manage-users-page-desktop.png" style="border: solid black 1px">
       <summary>Manage Users - Mobile</summary>
       <img src="../imgs/wireframes/wireframe-admin-manage-users-page-mobile.png" style="border: solid black 1px">
       <summary>Manage Users - Annotations</summary>
       <img src="../imgs/wireframes/wireframe-admin-manage-users-page-annotations.png" style="border: solid black 1px">
       <summary>Menu - Non-Login User</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-non-login-user-menu.png" style="border: solid black 1px">
       <summary>Menu - Logged-In User</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-logged-in-user-menu.png" style="border: solid black 1px">
       <summary>Menu - Admin</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-admin-menu.png" style="border: solid black 1px">
         <summary>Menu - Annotations</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-menu-annotations.png" style="border: solid black 1px">
   </details>

<!-- Insert wireframe 2 here by replacing the img src link -->
   <details open>
       <summary>User Details - Desktop</summary>
       <img src="../imgs/wireframes/wireframe-admin-user-details-page-desktop.png" style="border: solid black 1px">
       <summary>User Details - Mobile</summary>
       <img src="../imgs/wireframes/wireframe-admin-user-details-page-mobile.png" style="border: solid black 1px">
         <summary>User Details - Annotations</summary>
       <img src="../imgs/wireframes/wireframe-admin-user-details-page-annotations.png" style="border: solid black 1px">
        <summary>Arts - Mobile (Only)</summary> <!-- additional mobile-only -->
       <img src="../imgs/wireframes/wireframe-admin-arts-page-mobile-only.png" style="border: solid black 1px">
         <summary>Arts - Annotations</summary> <!-- additional mobile-only -->
       <img src="../imgs/wireframes/wireframe-admin-arts-page-annotations.png" style="border: solid black 1px">
        <summary>Arts Display - Desktop</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-admin-arts-display-page-desktop.png" style="border: solid black 1px">
       <summary>Arts Display - Mobile</summary> <!-- additional -->
       <img src="../imgs/wireframes/wireframe-admin-arts-display-page-mobile.png" style="border: solid black 1px">
         <summary>Arts Display - Annotations</summary> <!-- additional mobile-only -->
       <img src="../imgs/wireframes/wireframe-admin-arts-display-page-annotations.png" style="border: solid black 1px">
   </details> 

#### Design Principles & Justification

##### Wireframe 1 - (Admin) Manage Users

This wireframe provided for the “Users” screen for admin panel following Jakob Nielsen’s Usability Heuristics to have a clear visibility of system status via applying hover on and off states, disabled button states, labels, and button designs that prevent errors. It is like organisations admin panels and used error prone actions such as Delete All that is safeguarded which has confirmation and warnings. It is also limiting the number of actions Active, Suspend, and Delete All that applies Hick’s Law. Also, clickable targets are large for buttons, search and filter fields, and easy to reach which prevents selection errors followed by Fitts’s Law. Sidebar menu provides persistent access to other actions. Rows and radio buttons to navigate user details and enforce single selection that reduces cognitive confusion.

This wireframe simplifies the tasks by grouping actions, minimizes cognitive load and supporting bulk operations by using consistent patterns, visible options and dropdowns. The design also supports mobile view and responsive with stacked layouts, collapsible navigation, and ensures usability for each different device.

This wireframe is suitable for (3) user persona that is an administrative dashboard for managing users. His goals are to approve artist registrations and contents, maintain platform security, and review user data efficiently. Pain points such as struggling with identify and resolving system issues, and text readability are also addresses with clear layout, large spaces, and search and filter features.

##### Wireframe 2 - (Admin) User Details
This wireframe provided for the “User Details” screen for admin panel aligns with design principles and justification of all three Jakob Nielsen’s Usability Heuristics, Hick’s Law, and Fitts’s Law. It supports visibility and system status for admin to see users’ profile details such as name, age, location and total art count. Activate, Suspend, and Delete action buttons provides clear states and prevents errors by confirming critical changes.

All the labels, buttons, and navigation follow consistency between desktop and mobile devices. Action buttons are also aligned compact mobile versions respectively. The layout surface is clear to understand with their large, labelled buttons, clear visual previews of arts, and back navigation. The main system actions support simplifying decision making followed by Hick’s Law, art grids are structured reduces overwhelm when browsing artworks. Buttons are easy to tap for even small sized screens, and grid based layout provides clickable area to minimise errors followed by Fitts’s Law.

There are two layout justifications that desktop and mobile views which makes it easier to use. Desktop view has two column structure aligning with clarity and balance, and mobile view priorities vertical scrolling to support responsive design and reduces cognitive load for mobile users.

This wireframe is suitable for (3) user persona that is an administrative dashboard for managing users. His goals are to study user details to approve artist registrations and contents, maintain platform security, and review user data efficiently. Pain points such as struggling with identify and resolving system issues, and text readability are also addresses with clear layout, large spaces.

### Wireframes by ton0005

   <details open>
       <summary>Browse Art Listing - Desktop</summary>
       <img src="../imgs/wireframes/Browse-Art-Listing-Desktop.png" style="border: solid black 1px">
       <summary>Browse Art Listing - Mobile</summary>
       <img src="../imgs/wireframes/Browse-Art-Listing-mobile.png" style="border: solid black 1px">
   </details>

   <details open>
       <summary>Art Detail Page - Desktop</summary>
       <img src="../imgs/wireframes/Art-Detail-Page-Desktop.png" style="border: solid black 1px">
       <summary>Art Detail Page - Mobile </summary>
       <img src="../imgs/wireframes/Art-Detail-Page-mobile.png" style="border: solid black 1px">
   </details>

#### Design Principles & Justification
The Browse Art Listing wireframes uses a card-based layout with thumbnails, artwork names, and short descriptions. All the important sections including Home, Gallery, Log In, and Submit Artwork,... are always visible in the Navbar, which makes it easier for older and non-technical users to find their way without confusion. This also supports Jakob’s Law, helping users quickly scan artworks in a familiar pattern. Artworks are displayed in a three-column card layout on desktop, and 1 column in the mobile version ensuring clarity for older users, making cards larger and easier to tap on mobile. Each card has a thumbnail, title, and short description, with only one View button leading to Art Detail Page. This aligns with Hick’s Law by helping users make quick decisions. Icons (Submit, search, filter,...) are also used alongside or in place of text, which reduces visual clutter and supports faster recognition. This is especially helpful for users with limited English skills and for mobile users. 

The wireframe for the Art Detail Page follows familiar media viewer patterns (Airbnb, Unsplash,...) as mentioned by Jakob's law by adopting a high-resolution artwork carousel at the top. Information is organized into sections — Artwork Name, Artist Profile, Description, Artwork Details, and Location for easy management and navigation. The map provides context without requiring interaction, ensuring accessibility for users with slower devices. Large buttons and swipeable carousel arrows follow Fitts’s Law, ensuring that users can easily scroll and tap on objects, especially on mobile devices. 

These design choices reduce the learning curve, ensuring that both non-technical users, casual visitors, old users,... can use the web page confidently, with clear pathways, simple icons, and minimal distraction.

### Wireframes by isla107

<!-- Insert wireframe 1 here by replacing the img src link -->
   <details open>
       <summary>Landing Page</summary>
       <img src="../imgs/wireframes/landing-page-desktop.png" style="border: solid black 1px">
       <summary>Landing Page (Mobile View)</summary>
       <img src="../imgs/wireframes/landing-page-mobile.png" style="border: solid black 1px">
   </details>

<!-- Insert wireframe 2 here by replacing the img src link -->
   <details open>
       <summary>User Profile (Artist)</summary>
       <img src="../imgs/wireframes/user-profile-desktop.png" style="border: solid black 1px">
       <summary>User Profile (Artist) Mobile View</summary>
       <img src="../imgs/wireframes/user-profile-mobile.png" style="border: solid black 1px">
   </details>

#### Design Principles & Justification

The "Landing Page" is kept clear and welcoming. Top has just two main actions such as "Browse Arts" and "Join Us". This follows Hick's Law, which tells us that smaller choice sets enable humans to make decisions faster. To follow Jakob's Law, we make the design simple like most ordinary websites so that new visitors can immediately understand how to use it. Big search box with filter helps users find what they are looking for, and an interactive map shows art places, which is especially convenient for random users like Hiroshi. We use a hamburger menu and stacked sections to avoid crowding on mobile users. Pagination improves page performance for older devices, which helps users who browse using tablets.

On the other hand, "Profile Settings" is intended to be editable by artists to easily modify their details. The form breaks down into separate fields such as full name, bio, and personal contact with a profile picture, aligned with Miller's Law to prevent confusion by grouping similar details in one place. Labels and placeholders guide the user to avoid mistakes. The Save and Cancel buttons are placed at the bottom to help users like Kelly feel at ease in updating or discarding changes.

Below the form is a list of submissions that shows the artist's artworks with statuses such as "Pending", "Approved", and "Rejected". This provides explicit feedback, as per Nielsen's visibility of system status. Toggle buttons enable artists to show or hide artworks, giving artists more control for mobile users. Pagination is also helpful to artists like Allira because the page loads in bite-sized, fast pieces.

### Wireframes by dima0050

<!-- Insert wireframe 1 here by replacing the img src link -->
   <details open>
       <summary>Submit New Art Entry</summary>
       <img src="../imgs/wireframes/submit-new-art-entry-desktop-wireframe.png" style="border: solid black 1px">
       <summary>Submit New Art Entry (Mobile View)</summary>
       <img src="../imgs/wireframes/submit-new-art-entry-mobile-wireframe.png" style="border: solid black 1px">
   </details>

<!-- Insert wireframe 2 here by replacing the img src link -->
   <details open>
       <summary>Manage My Submission</summary>
       <img src="../imgs/wireframes/manage-my-submission-desktop-wireframe.png" style="border: solid black 1px">
       <summary>Manage My Submission (Mobile View)</summary>
       <img src="../imgs/wireframes/manage-my-submission-mobile-wireframe.png" style="border: solid black 1px">
   </details>

#### Design Principles & Justification

The wireframe provided for the “Submit Art Entry” screen features a step-by-step form layout with clearly labelled fields to prevent overwhelming the users. This form interaction is similar to social media forms following Jakob’s Law to reduce the learning curve.

This form is sectioned into three parts: Artwork Information, Artist Information, and Choose Location following Miller’s law. Minimal primary buttons are also provided with explicit labels such as “Done”, “Save Draft”, and “Cancel” to minimize decision fatigue aligning with Hick’s Law by reducing the number of possible actions at a given time.

While the Image Upload involves a familiar Drag-and-Drop feature, a “Browse” button is also included to ensure inclusivity across devices and to ensure that low-tech users can easily navigate in this section. After filling up the required field and clicking the “Done” button, a preview of this form will be shown before submission.
These design choices support two (2) of the four (4) user personas provided: Allira, who often deals with slow internet and needs to save drafts, and Kelly, who is anxious about pressing the wrong button and benefits from preview and undo options.

On the other hand, the wireframe above for “Manage My Submission” screen is designed in order to help artists to review, edit, or filter their entries easily. Most filters are designed as dropdowns for the submission status and art type to reduce visual clutter aligning with Miller’s Law by reducing the number of items user must hold in working memory. However, the approval status or review status (All, Approved, Pending Review, and Rejected) is presented as tabs at the top of the list. Meanwhile, Hick’s law is followed by ensuring that only a small number of clear actions are possible.

Instead of infinite scroll, pagination is used for a better performance on older devices supporting Kelly’s slow laptop and Allira’s phone. The “Delete” entry button invoke a confirmation alert to prevent mistakes, which is important for hesitant users like Kelly.
