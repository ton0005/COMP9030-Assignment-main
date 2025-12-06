# Usability Testing Report

## 1. Usability Test Plan

### 1.1 Objectives

The primary objective of this usability evaluation is to assess how effectively and efficiently users can navigate and interact with the **Indigenous Art Atlas** website to achieve their goals. The evaluation focuses on identifying design strengths and usability challenges across key user roles — _visitor, artist, administrator,_ and _registered user_ — through realistic task scenarios. Specifically, the test aims to measure ease of navigation, clarity of system feedback, task completion accuracy, and overall user satisfaction. By analysing participant performance and feedback, the study seeks to determine the site’s current usability level, uncover pain points affecting task efficiency, and provide evidence-based recommendations to enhance the overall user experience and accessibility of the system.

### 1.2 Scope
Functional testing was conducted for key front-end features and core back-end user interactions of the Indigenous Art Atlas system. The usability test focused on assessing how effectively users could complete the following main functions:
- Browsing and exploring artworks without logging in.
- Registering new users
- Submitting artworks.
- Moderating artwork submissions.
- Managing artist profiles.
- Managing artist collections

The following non-functional areas were not included in the scope of this usability test:
- System performance.
- Data integrity.
- Security and authentication mechanisms

### 1.3 Target Users / Participants
The usability test involved participants who represent the primary user groups of the Indigenous Art Atlas website. The goal was to ensure that feedback reflects a variety of perspectives and technical backgrounds relevant to real-world use.

Target User Roles:

- Casual Visitors – General users exploring Indigenous artworks and cultural information.
- Artists – Users submitting and managing their own artwork contributions.
- Administrators – Users reviewing and moderating submissions to maintain quality.
- Registered Users – Users who create accounts to save and organize artwork collections.

A total of five (5) participants were selected. Most participants were university students aged between 21–40 years, with varying familiarity levels in Indigenous art but moderate to high comfort using technology and web-based applications.

### 1.4 Test Environment & Tools

All usability tests were conducted in a controlled setting to ensure consistency across participants. The following tools and setup were used during the sessions:

| **Category**           | **Description**                                                                 |
|--------------------------|---------------------------------------------------------------------------|
| **Test Location**        | Flinders University – Tonsley                                       |
| **Platform**             | Indigenous Art Atlas web application (hosted on GitHub Codespaces)        |
| **Devices**              | Laptop with keyboard and mouse                     |
| **Browser**              | Google Chrome (latest version)                                            |
| **Data Collection Tools**| Printed UX Evaluation Forms (Pre-Test, SEQ, SUS)                          |
| **Recording & Notes**    | Manual observer notes and screenshots during testing                      |
| **Analysis Tools**       | Excel and shared documents for data compilation                   |

All participants used the same version of the system to ensure fairness and reliability of results.

### 1.5 Test Scenarios

The following table outlines the **four key usability test scenarios** designed to represent common user roles and goals within the Indigenous Art Atlas system. Each task focuses on evaluating navigation, interaction, and task completion efficiency across different user types.


| **Task ID** | **Scenario**             | **User Role**             | **Objective** |
|--------------|--------------------------|---------------------------|----------------|
| **T1** | **Explore Artworks** | Casual Visitor | Navigate the Indigenous Art Atlas website to browse artworks using the Art Location Map on the landing page, and apply filters or search options on the Gallery page. |
| **T2** | **Submit Artwork** | Artist | Register a new account and submit an artwork by completing the form with a title, description, image, and location notes. |
| **T3** | **Moderate Submissions** | Administrator | Log in as an administrator, review submitted artworks, and remove inappropriate or duplicate submissions from the moderation queue. |
| **T4** | **Manage Profile & Collections** | Artist / Registered User | Edit personal profile details and manage artwork collections — including creating, editing, and deleting artworks or collections successfully. |


### 1.6 Metrics & Success Criteria

| Metric                   | Description                                                    | Measurement          | Target                |
| ------------------------ | -------------------------------------------------------------- | -------------------- | --------------------- |
| **Task Completion Rate** | % of participants completing each task successfully            | Calculated per task  | ≥ 90 %                |
| **Error Rate**           | Number of incorrect actions or retries                         | Observation          | ≤ 10 %                |
| **SEQ Rating**           | Perceived task difficulty (1 = Very Difficult → 7 = Very Easy) | 7-point Likert Scale | ≥ 5.0                 |
| **Confidence Rating**    | Participant self-reported success confidence                   | 7-point Likert Scale | ≥ 5.0                 |
| **SUS Score**            | Overall usability rating                                       | Brooke (1986) Method | ≥ 70 (Good Usability) |

### 1.7 Test Procedure

1. **Preparation**
   - Codespaces environment was reset to ensure consistent test data.
   - Participants received a printed evaluation form, including background questions, task descriptions, test steps, and UI screenshots.
2. **Introduction**
   - Moderator (Truc) introduced the purpose of the study and obtained participant consent.
3. **Task Execution**
   - Participants performed four predefined tasks one at a time.
   - Observers (Chinie) recorded comments, errors, and SEQ/SUS responses.
   - Participants rated each task using the SEQ and Confidence scales.
4. **Post-Test**
   - Participants completed the System Usability Scale (SUS) questionnaire to evaluate overall ease of use.
5. **Debrief**
   - Additional qualitative feedback was collected to capture perceptions, challenges, and improvement ideas.
6. **Data Analysis and Reporting**
   - Data Analyst (Manzarul) compiled quantitative data and calculated averages and success rates.
   - Report Writer (Esra) synthesised results, created tables, and drafted recommendations.

### 1.8 Roles & Responsibilities

| Role               | Team Member          | Responsibilities                                                           |
| ------------------ | -------------------- | -------------------------------------------------------------------------- |
| **Test Moderator** | _Thi Thanh Truc Ton_ | Introduced test, guided participants, ensured consistency across sessions. |
| **Observer**       | _Chinie Dimacquiat_  | Recorded errors, participant comments, and SEQ/SUS responses.              |
| **Data Analyst**   | _Manzarul Islam_     | Compiled quantitative data and calculated averages and success rates.      |
| **Report Writer**  | _Esra Karakecili_    | Synthesised results, created tables, and drafted recommendations.          |

### 1.9 Test Schedule

| Week    | Date       | Activity                     | Duration  | Plantform      | Location    |
| ------- | ---------- | ---------------------------- | --------- | -------------- | ----------- |
| Week 12 | 28-10-2025 | Main Usability Test Sessions | 1.5 hours | Codespaces     | Tonsley G02 |
| Week 12 | 31-10-2025 | Data Compilation & Analysis  | 4 hours   | Team Workspace | Tonsley G4  |
| Week 12 | 01-11-2025 | Report Preparation & Review  | 5 hours   | Shared Docs    | Online      |

### 1.10 Pre-Test Questionnaire

All participants completed a Pre-Test Questionnaire to collect demographic information and assess their familiarity with art platforms, Indigenous culture, and technology usage habits before beginning the usability testing. This questionnaire included the following key questions:

1. What is your age range?
2. What is your gender?
3. What is your current occupation or field of study?
4. How often do you use websites to explore art, history, or culture?
5. How familiar are you with Indigenous Australian art or culture?
6. What device do you usually use to browse websites?
7. How comfortable are you with technology (websites, forms, maps)?
8. Have you used online maps (e.g., Google Maps, museum maps) before?
9. Have you ever uploaded content to a website?
10. How often do you create accounts or log in to websites?

## 2. Usability Test Execution & Results

### 2.1 Test Session Overview

Each participant was given a copy of the UX Evaluation Test Form and was given instructions about what to expect during the evaluation. They were also informed about the structure of the test session which involdes the following:

- Answer the pre-test questionnaire
- Perform the provided tasks, which includes answering Single-Ease Questions (SES)
- Answer the System Usability Scale (SUS) 1uestionnaire

During the duration of the test session, at least 1 member of the group is with the participant to guide them when needed and to answer the questions that they have when performing the tasks.

Most of the users noted similar issues when performing the tasks which are further discussed in Section 2.4.

### 2.2 Participant Demographics

<!-- Participant Demographics' Charts -->
<details open>
      <summary>Participant Demographics' Charts</summary>
      <img src="../cycle4/imgs/participant-demographics-chart.jpg" style="border: solid black 1px">
</details>
The image above shows the five (5) participants' demographics who are primarily aged between 21 and 40 years, which represents young adulthood user group. Majority of the participants were male (4 out of 5), and most identified as students (4 out of 5) which suggests that most participants are comfortable or very comfortable with using technology. However, their familiarity with Indigenous Australian art or culture varied as most answered that they have only slight or no prior knowledge about it.

Most of the participants generally accessed websites through desktop or laptop devices and all were experienced with online accounts, content uploads, and map-based interfaces.

#### 2.3.1 Single Ease Question (SEQ)

Single Ease Question 1
| Task | User 1 | User 2 | User 3 | User 4 | User 5 | Mean |
|-------|--------|--------|--------|--------|--------|---------|
| Task 1: Explore Art | 6 | 6 | 6 | 7 | 6 | **6.2** |
| Task 2: Submit Artwork | 5 | 7 | 6 | 6 | 5 | **5.8** |
| Task 3: Admin Moderation | 6 | 6 | 7 | 6 | 6 | **6.2** |
| Task 4: Manage Profile | 6 | 7 | 6 | 6 | 6 | **6.2** |

Single Ease Question 2
| Task | User 1 | User 2 | User 3 | User 4 | User 5 | Mean |
|-------|--------|--------|--------|--------|--------|---------|
| Task 1: Explore Art | 6 | 7 | 6 | 7 | 6 | **6.4** |
| Task 2: Submit Artwork | 6 | 7 | 7 | 6 | 6 | **6.4** |
| Task 3: Admin Moderation | 6 | 6 | 6 | 6 | 6 | **6.0** |
| Task 4: Manage Profile | 6 | 7 | 7 | 6 | 6 | **6.4** |

These results indicates that most users found the tasks easy to complete as per SEQ 1 Mean, while it also shows that all of the users are confident that they completed the given tasks successfully based on SEQ 2 Mean. The most challenging task based on the tables provided above is Task 3: Admin Moderation which could be justified as this task features complex steps. During that task, most of the participants also noted that they got confused with the "Delete All" button when deleting selected submission entries.

#### 2.3.2 System Usability Scale (SUS)

After completing all four tasks, participants filled out the **System Usability Scale (SUS)** questionnaire to measure overall system satisfaction.  
SUS uses ten 5-point Likert-scale statements to calculate a score from 0 to 100, where > 70 represents good usability.

User 1
| Q | Response (R) | Contribution | Total |
|---|--------------|--------------|-------|
| 1 | 4 | R - 1 | 3 |
| 2 | 1 | 5 - R | 4 |
| 3 | 4 | R - 1 | 3 |
| 4 | 1 | 5 - R | 4 |
| 5 | 4 | R - 1 | 3 |
| 6 | 2 | 5 - R | 3 |
| 7 | 4 | R - 1 | 3 |
| 8 | 2 | 5 - R | 3 |
| 9 | 5 | R - 1 | 4 |
| 10 | 2 | 5 - R | 3 |
| **Score:** | | | **82.5** |

User 2
| Q | Response (R) | Contribution | Total |
|---|--------------|--------------|-------|
| 1 | 5 | R - 1 | 4 |
| 2 | 2 | 5 - R | 3 |
| 3 | 4 | R - 1 | 3 |
| 4 | 3 | 5 - R | 2 |
| 5 | 4 | R - 1 | 3 |
| 6 | 2 | 5 - R | 3 |
| 7 | 5 | R - 1 | 4 |
| 8 | 2 | 5 - R | 3 |
| 9 | 4 | R - 1 | 3 |
| 10 | 2 | 5 - R | 3 |
| **Score:** | | | **77.5** |

User 3
| Q | Response (R) | Contribution | Total |
|---|--------------|--------------|-------|
| 1 | 4 | R - 1 | 3 |
| 2 | 2 | 5 - R | 3 |
| 3 | 4 | R - 1 | 3 |
| 4 | 2 | 5 - R | 3 |
| 5 | 5 | R - 1 | 4 |
| 6 | 1 | 5 - R | 4 |
| 7 | 4 | R - 1 | 3 |
| 8 | 2 | 5 - R | 3 |
| 9 | 5 | R - 1 | 4 |
| 10 | 1 | 5 - R | 4 |
| **Score:** | | | **75** |

User 4
| Q | Response (R) | Contribution | Total |
|---|--------------|--------------|-------|
| 1 | 4 | R - 1 | 3 |
| 2 | 1 | 5 - R | 4 |
| 3 | 4 | R - 1 | 3 |
| 4 | 1 | 5 - R | 4 |
| 5 | 4 | R - 1 | 3 |
| 6 | 1 | 5 - R | 4 |
| 7 | 4 | R - 1 | 3 |
| 8 | 2 | 5 - R | 3 |
| 9 | 5 | R - 1 | 4 |
| 10 | 1 | 5 - R | 4 |
| **Score:** | | | **87.5** |

User 5
| Q | Response (R) | Contribution | Total |
|---|--------------|--------------|-------|
| 1 | 5 | R - 1 | 4 |
| 2 | 1 | 5 - R | 4 |
| 3 | 5 | R - 1 | 4 |
| 4 | 1 | 5 - R | 4 |
| 5 | 5 | R - 1 | 4 |
| 6 | 2 | 5 - R | 3 |
| 7 | 5 | R - 1 | 4 |
| 8 | 2 | 5 - R | 3 |
| 9 | 5 | R - 1 | 4 |
| 10 | 2 | 5 - R | 3 |
| **Score:** | | | **87.5** |

SUS Score Summary
| Participant | SUS Score | Rating Adjective |
|--------------|-----------|---------|
| P1 | 82.5 | Excellent |
| P2 | 77.5 | Good |
| P3 | 75 | Good |
| P4 | 87.5 | Best Imaginable |
| P5 | 92.5 | Best Imaginable |
| **Average** | **83** | **Excellent** |

The provided tasks within Indigenous Art Atlas achieved an **average SUS score of 83**, placing it in the _“Excellent”_ range. This value is considered within the 90-95 percentile range with a grade of A. This shows that the system provides users excellent usability across functions that are included in this usability test. However, as this usability test only features a small group of users, potential sampling bias may exist.

### 2.4 Qualitative Results

#### 2.4.1 Observation Notes

### Observations

The following table summarises key **issues, bugs, and user feedback** identified during the usability testing of the Indigenous Art Atlas system. Each observation is linked to the corresponding task and user, highlighting both functional and usability concerns to guide future improvements.

| **Task ID** | **Task Name** | **User** | **Observation / Comment** |
|--------------|----------------|-----------|-----------------------------|
| **T2** | Submit Artwork | User 1 | Found a bug when saving a draft and submitting an artwork — the system creates duplicate entries instead of overwriting the previous draft. |
| **T2** | Submit Artwork | User 1 | Submitting a saved draft does not update the previous version, leading to data inconsistency. |
| **T3** | Moderate Submissions | User 1 | Found a bug in the admin panel when managing artwork submissions caused by user draft entries. |
| **T3** | Moderate Submissions | User 1 | Reported an artwork override issue, where the admin’s edit overwrote the **artist’s name** field. |
| **T3** | Moderate Submissions | User 1 | Suggested renaming the “Delete All” button to “Delete Selected” to prevent accidental deletions. |
| **T3** | Moderate Submissions | User 4 | Agreed that the artwork management function** could be improved by changing the “Delete All” button to “Delete Selected.” |
| **T3** | Moderate Submissions | User 5 | Found the delete buttons confusing and risky and recommended renaming “Delete All” to “Unpublish” to preserves data for audit trail and accidentally data loss. |
| **T4** | Manage Profile & Collections | User 1 | Noted that the “Edit Profile” button label disappears on hover, making it unclear if the button is active. |
| **T4** | Manage Profile & Collections | User 1 | Suggested that once an artwork is added to a collection, it should no longer appear in the selection list — remove or disable the “Add” button. |
| **T4** | Manage Profile & Collections | User 4 | Found that the **art type field was not saved when editing an artwork, indicating an issue with data persistence. |

#### 2.4.2 Participant Comments

This table show the provided comments of the participant after performing all of the tasks.

| Participant | Comments                                                                                                                                                                                                                                                                                                                                                                                                                    |
| ----------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| P1          | "Artist/Community name is already entered while submit art, it does not show in edit artwork submission. Also, image is not seen. 'Delete Selected' instead of 'Delete All.' 'Edit profile' button in profile view text vanishes on hover. New collection form should reset when clicking outside. Rex's collection -> typing to add artwork, I can see both my painting one of which was already deleted but still shows." |
| P2          | "- While register a new user, it would be better if it redirect it to dashboard instead of login. - In admin dashboard, the navigation bar is not available. - There is no annotation of name of admin at top right corner like 'Admin or User' - Footer links are not working."                                                                                                                                            |
| P3          | "I used this website, and it was very good to navigate and we can see so much good colours and designs. It's pretty good to use this website"                                                                                                                                                                                                                                                                               |
| P4          | "- Nice UI - Consistency design - Transparent UI"                                                                                                                                                                                                                                                                                                                                                                           |
| P5          | "The interface is well-designed; however, it could be improved by disabling hard deletion and replacing it with an ‘Unpublish’ function to preserve records for audit tracking and potential restoration.                                                                                                                                                                                                                                                                                                                                                                                                                         |

### 2.5 Summary Table of Findings

Based on the tables provided in Section 2.3.1 and 2.3.2, it can be noted that the tasks covered in this usability test is easy to perform and that these tasks have excellent usability. However, despite these results, improvements are still needed in areas that the participants noted Section 3.2 of this report.

## 3. Usability Analysis & Recommendations

### 3.1 Overview of Findings

The usability evaluation of the Indigenous Art Atlas identified several usability issues such as visibility, consistency, and efficiency issues that affects user satisfaction and the task completion. The usability test  overall result is good with an average of SUS score 83, however some of the participants faced several challenges that they were limited or prevented from completing their tasks and it affected its performance. These issues shows submission reliability, feedback visibility, and consistency workflow across three different user roles that are New Registered Users, Artists, and Administrators.

This analysis summarises the identified issues, assesses their severity levels, and provides recommendations based on both quantitative results and qualitative observations that are collected during testing sessions.

**A Test Form from a Participant:**

![Test Form 1 — Findings from User 1](./imgs/test-form.png)

### 3.2 Identified Usability Issues

| Issue ID | Description | Task | Severity | Root Cause | Recommendation |
|-----------|--------------|--------|-----------|-------------|--------------|
| UI-01 | Duplicate submissions created when saving draft then submitting artwork | Task 2 | High | getFormData() function fails to get the latest submission_id, causes "Save & Submit" to create new entry rather than updating the draft | Implement proper overwrite validation logic to update existing drafts |
| UI-02 | Artist name disappears when admin edits artwork submission | Task 3 | High | applyArtistRoleLogic() function overwrites existing artist data due to untracked editing state | Store artist information during admin edits to be used in field |
| UI-03 | "Accept/Reject/Delete All" button labels causes user confusion | Task 3 | Medium | Button labels don't match actual action scope that deletes selected items, not all items | Rename button labels to "Accept/Reject/Delete Selected" for clarity |
| UI-04 | After Registration it redirects to login page instead of dashboard page | Task 4 | Medium | Incomplete registration flow that redirect users to login page rather than dashboard page | Update registration flow to redirect directly to dashboard page after account creation |
| UI-05 | "Edit Profile" button text vanishes on hover | Task 4 | Low | CSS hover-state conflict causes text to disappear when cursor hovers over button | Fix CSS by adding hover text color to button styling |


**Issue 1.1:** Duplicate Submissions - Save Draft and Save & Submit buttons
![Issue 1.1 — Submit Artwork](./imgs/issue-1.png)

**Issue 1.2:** Duplicate Submissions - Duplicated artworks listed in Artist Manage Submissions
![Issue 1.2 — Submit Artwork](./imgs/issue-2.png)
User 1 found a bug when saving draft and submitting an artwork. It duplicates the entry and does not overwrite the previously saved entry.​

**Issue 1 Fix**
Modifying the getFormData() function in submit-artwork.js to get the latest submission_id value. This will result in "Save & Submit" action will update the same entry rather than creating a duplicate. ​

**Issue 2:** Artist Name Not Shown in Admin Edit Artwork
![Issue 2 — Admin Edit Artwork](./imgs/issue-3.png)
User 1 found bug when editing an artwork submission as admin. The artist name value disappear.​

**Issue 2 Fix**
A flag can be added in submit-artwork.js to track whether editing an existing submission to skip role logic in applyArtistRoleLogic() function to avoid override.​

**Issue 3:** Labeling Issue in Admin Moderate Queue
![Issue 3 — Admin Moderate Queue](./imgs/issue-4.png)
User 1 comment on delete button. "Delete Selected" rather than "Delete All".
​
**Issue 3 Fix**
- Accept All, Reject All, and Delete All buttons can be renamed as Accept Selected, Reject Selected, and Delete Selected.​

**Issue 4:** Redirects to Login page after registeration
User 2 approached that while registering as a new user, it would be better if it redirects to dashboard page instead of login page. 

**Issue 4 Fix**
Navigate user to dashboard page instead of login page after registration.

**Issue 5:** Edit Profile button text hover issue in Edit Profile 
![Issue 5 — Edit Profile](./imgs/issue-9.png)

**Issue 5 Fix**
This issue is likely that the button text is disappearing due to CSS conflicts. It can be fixed with using no wrap to prevent from wrapping to a new line where it might become hidden or changing color to white on hover.​

### 3.3 Root Cause Analysis

The root cause analysis identified that high-severity issues (UI-01 and UI-02) created insufficient validation logic between the front-end side form and back-end side data persistence. getFormData() function failed to track and update the correct submission_id, and applyArtistRoleLogic() function overwrote artist information during admin edits artwork submission. These issues causes data integrity and user satisfaction in the system's reliability.

Medium-severity issues (UI-03 and UI-04) resulted in user feedback with unclear labeling. The "Accept/Reject/Delete All" button labels created a mismatch between user expectations and actual system behavior, while the post registration redirect failed to provide confirmation of successful account creation. Both issues failing to follow Nielsen's usability heuristics, suc as "matching between system and the real world" and "visibility of system status," leads user to having delays and confusion.

The low-severity issue (UI-05) was associated to a CSS styling conflict issue in the "Edit Profile" button's hover state, causes the button text to disappear. While this issue is minimal functional impact, it affects the system's quality and accessibility and concerns users feedback.

### 3.4 Severity Assessment

| Severity | Definition | Issues | Rationale |
|-----------|-------------|---------|------------|
| High | Major functional or data integrity failures that prevents task completion. | UI-01, UI-02 | Both caused loss of accuracy or prevented successful submissions and edits. |
| Medium | Causes confusion, delays, or inconsistency but allows completion. | UI-03, UI-04 | Affects clarity and system feedback without blocking task completion. |
| Low | Aesthetic issue that does not affect functionality. | UI-05 | Cosmetic inconsistency impacting visual clarity only. |

### 3.5 Recommendations & Prioritisation

| Priority | Recommendation                              | Expected Impact          |
| -------- | ------------------------------------------- | ------------------------ |
| High     | Fix duplicate entry bug and overwrite logic | Prevents data corruption |
| Medium   | Rename “Delete All” → “Delete Selected”     | Improves clarity         |
| Low      | Fix hover styling for Edit Profile          | Enhances UI consistency  |

### 3.6 Expected Improvements

Recommended enhancements will improve system usability and user experience. Expected outcomes includes:

Data Integrity & Reliability
- With proper validation logic and preventing database corruption, eliminate duplicate submissions.
- Maintain content ownership integrity, and administrative edits

User Experience & Workflow Efficiency
- Implement bulk action buttons to reduce user delays and decision making time
- Simplify user login to improve the registration to dashboard flow
- Maintain visual consistency with improved hover states and by supporting better accessibility

System Alignment with Industry Standards
Improvements listed below directly address violations of Nielsen's 10 Usability Heuristics:
- Heuristic #2 Matching system and the real world: Clarified button labels to reflect actual system behavior
- Heuristic #5 Error prevention: Implement validation to avoid duplicate submissions and data overwrites
- Heuristic #8 Minimalist design: Ensuring consistent visual presentation

However, these recommendations align with ISO 9241-210 principles of user centered design, and system effectiveness by task completion accuracy, efficiency with reduced steps and errors, and user satisfaction.

These improvements are expected to raise the system's SUS score from its current "Good" rating (83) toward the "Excellent" threshold (85+) in future cycles.

## 4. Conclusion

The usability testing confirmed that the Indigenous Art Atlas system performs well for navigation and general tasks. However, a few functional bugs and clarity issues were identified in artwork submission and profile management.  
Implementing the recommended fixes will significantly improve efficiency, reduce confusion, and enhance user confidence. A second round of usability testing is recommended after revisions.

## 5. Appendices

### 5.1 Raw Data Tables

#### 5.1.1 Participant Demographics Summary

| Participant | Age Range | Gender | Occupation | Tech Comfort | Indigenous Art Familiarity | Primary Device |
|-------------|-----------|--------|------------|--------------|---------------------------|----------------|
| P1 | 31–40 | Male | Student | Very Comfortable | Somewhat Familiar | Desktop/Laptop |
| P2 | 21–30 | Male | Student | Very Comfortable | Not Familiar | Smartphone |
| P3 | 21–30 | Male | Student | Comfortable | Slightly Familiar | Desktop/Laptop |
| P4 | 31–30 | Female | Student | Very Comfortable | Not Familiar | Desktop/Laptop |
| P5 | 31–40 | Male | Engineer | Very Comfortable | Slightly Familiar | Desktop/Laptop |

#### 5.1.2 Task Completion & SEQ Scores

Single Ease Question 1 (Task Difficulty): 1 = Very Difficult, 7 = Very Easy

| Task | P1 | P2 | P3 | P4 | P5 | Mean | Target (5 and above) |
|------|----|----|----|----|-----|------|-------------------|
| Task 1: Explore Art | 6 | 6 | 6 | 7 | 6 | 6.2 | ✓ Yes |
| Task 2: Submit Artwork | 5 | 7 | 6 | 6 | 5 | 5.8 | ✓ Yes |
| Task 3: Admin Moderation | 6 | 6 | 7 | 6 | 6 | 6.2 | ✓ Yes |
| Task 4: Manage Profile | 6 | 7 | 6 | 6 | 6 | 6.2 | ✓ Yes |
| **Overall Mean** | | | | | | **6.1** | ✓ Yes |

Single Ease Question 2 (Confidence in Success): 1 = Not Confident, 7 = Extremely Confident

| Task | P1 | P2 | P3 | P4 | P5 | Mean | Target (5 and above) |
|------|----|----|----|----|-----|------|-------------------|
| Task 1: Explore Art | 6 | 7 | 6 | 7 | 6 | 6.4 | ✓ Yes |
| Task 2: Submit Artwork | 6 | 7 | 7 | 6 | 6 | 6.4 | ✓ Yes |
| Task 3: Admin Moderation | 6 | 6 | 6 | 6 | 6 | 6.0 | ✓ Yes |
| Task 4: Manage Profile | 6 | 7 | 7 | 6 | 6 | 6.4 | ✓ Yes |
| **Overall Mean** | | | | | | **6.3** | ✓ Yes |

#### 5.1.3 System Usability Scale (SUS) Raw Responses

5-point Likert Scale: 1 = Strongly Disagree, 5 = Strongly Agree

| Question | P1 | P2 | P3 | P4 | P5 |
|----------|----|----|----|----|-----|
| Q1: I would like to use this website frequently | 4 | 5 | 4 | 4 | 5 |
| Q2: I found the website unnecessarily complex | 1 | 2 | 2 | 1 | 1 |
| Q3: I thought the website was easy to use | 4 | 4 | 4 | 4 | 5 |
| Q4: I would need technical support to use this | 1 | 3 | 2 | 1 | 1 |
| Q5: Functions were well integrated | 4 | 4 | 5 | 4 | 5 |
| Q6: There was too much inconsistency | 2 | 2 | 1 | 1 | 2 |
| Q7: Most people would learn quickly | 4 | 5 | 4 | 4 | 5 |
| Q8: I found the website cumbersome to use | 2 | 2 | 2 | 2 | 2 |
| Q9: I felt confident using the website | 5 | 4 | 5 | 5 | 5 |
| Q10: I needed to learn a lot first | 2 | 2 | 1 | 1 | 2 |
| Calculated | 82.5 | 77.5 | 75.0 | 87.5 | 92.5 |
| **Average SUS Score** | | | | | **83.0** |

#### 5.1.4 Task Completion Status

| Task | P1 | P2 | P3 | P4 | P5 | Success Rate | Target above 90% |
|------|----|----|----|----|-----|--------------|-------------------|
| Task 1: Explore Art | ✓ | ✓ | ✓ | ✓ | ✓ | 100% | ✓ Yes |
| Task 2: Submit Artwork | ✓* | ✓ | ✓ | ✓ | ✓ | 100% | ✓ Yes |
| Task 3: Admin Moderation | ✓* | ✓ | ✓ | ✓ | ✓ | 100% | ✓ Yes |
| Task 4: Manage Profile | ✓* | ✓ | ✓ | ✓* | ✓ | 100% | ✓ Yes |

*Completed with minor issues

### 5.2 Script

Hello, thank you for participating in our test today. We will be asking for your feedback on the Indigenous Art Atlas website. The feedback you provide will be anonymous. Please follow the user evaluation document provided — you will be asked to complete four tasks using the website. 

As you complete each task, please speak your thoughts aloud so your understanding of how to use the website can be recorded. You will be timed and observed; however, you should take as much time as necessary to complete each task at your own pace. 

If there is anything you do not understand or if you get stuck, please ask for assistance. Before you begin, please fill out the questionnaire, and after you finish each task make sure to answer the two Single Ease Question (SEQ) that follows. 

Finally, you will be asked to answer 10 questions about system usability. This process should take no more than 20 minutes. Please start whenever you are ready. 

### 5.2 UX Evaluation Test Form

Before beginning, please answer the following questions:

### 1. What is your age range?
- [ ] Under 21
- [ ] 21–30
- [ ] 31–40
- [ ] 41–50
- [ ] 51–60
- [ ] 61 and over

### 2. What is your gender?
- [ ] Male
- [ ] Female
- [ ] Non-binary / Prefer not to say

### 3. What is your current occupation or field of study?
_______________________________________________________________________

### 4. How often do you use websites to explore art, history, or cultural content?
- [ ] Daily
- [ ] Weekly
- [ ] Monthly
- [ ] Rarely
- [ ] Never

### 5. How familiar are you with Indigenous Australian art or culture?
- [ ] Very familiar
- [ ] Somewhat familiar
- [ ] Slightly familiar
- [ ] Not familiar

### 6. What type of device do you usually use to browse websites?
- [ ] Desktop / Laptop
- [ ] Smartphone
- [ ] Tablet
- [ ] Other: _______________________

### 7. How would you rate your overall comfort level with technology (using websites, forms, maps, etc.)?
- [ ] Very comfortable
- [ ] Comfortable
- [ ] Somewhat comfortable
- [ ] Not comfortable

### 8. Have you ever used an online map or location-based website (e.g., Google Maps, museum maps)?
- [ ] Yes, frequently
- [ ] Occasionally
- [ ] Rarely
- [ ] Never

### 9. Have you ever uploaded content (photos, text, or art) to a website or online form before?
- [ ] Yes
- [ ] No

### 10. How often do you create user accounts or log in to websites that require registration?
- [ ] Very often (weekly or more)
- [ ] Occasionally (monthly)
- [ ] Rarely
- [ ] Never

---

That completes the background questionnaire. The following sheet lists the tasks we would like you to complete using the Indigenous Art Atlas website. After each task, please answer the provided questions and record any additional thoughts or observations you had while completing the task. After completing all tasks, you will take a final questionnaire about your overall experience using the Indigenous Art Atlas website.

---

## Task 1: Casual Visitor Explore Art Without Logging In

### STEPS TO FOLLOW:

#### A. Art Exploration using the Art Location Map
- Access the homepage of the website, Indigenous Art Atlas.
- Scroll down to 'Art Location Map' section after the 'Welcome' section.
- Use the 'Categories' filter at the left of the map to filter the desired categories.
- Select any map markers on the map and click the button 'View Details.'

#### B. Art Exploration using the Browse Art Feature
- Access the homepage of the website by clicking 'Home' on the navigation bar.
- Search artwork, artist, place, or category by typing in the search bar, and clicking the 'Browse Arts' button or by clicking enter.
- You will be redirected to the 'Gallery' page entitled 'Browse our Collection.' If desired, use the filters provided at the top (search bar and filters).
- Select any artwork provided. If no artwork is provided, modify the filters.

### 1. Overall, I found this task…

Very difficult 1 — 2 — 3 — 4 — 5 — 6 — 7 Very easy

### 2. How confident are you that you completed the task successfully?

Not at all confident 1 — 2 — 3 — 4 — 5 — 6 — 7 Extremely confident

---

## Task 2: User Create Account and Submit Artwork

### STEPS TO FOLLOW:

#### Step 1: Create an Account
- Go to the Indigenous Art Atlas homepage.
- Click Login on the navigation bar — this will take you to the Login Page.
- At the bottom of the login window, click Register Here to open the Create Account Page.
- Fill in all the required information.
- If you are an artist, tick the box "I am applying to be an artist."
- Tick the Terms and Conditions box.
- Click Create Account to complete your registration.

#### Step 2: Submit an Artwork
- Click Login on the navigation bar to go to the Login Page.
- Enter your username and password, then click Log In.
- Once logged in, click Submit an Artwork on the navigation bar — this will take you to the Submit an Artwork Page.
- Fill in the required information about your artwork.
- Click Browse to upload your image(s).
- Choose one of the following options:
  - a. I am an Artist, or
  - b. Credit an Artist (if you are submitting on behalf of someone else).
- On the map, select the location of the artwork by dropping a pin.
- Choose the Location Sensitivity Level and add notes if necessary.
- Finally, click Save and Submit to complete your submission.

### 1. Overall, I found this task…

Very difficult 1 — 2 — 3 — 4 — 5 — 6 — 7 Very easy

### 2. How confident are you that you completed the task successfully?

Not at all confident 1 — 2 — 3 — 4 — 5 — 6 — 7 Extremely confident

---

## Task 3: Admin Art Submission Moderation Queue

### STEPS TO FOLLOW:
- Open the home page of Indigenous Art Atlas. (See Figure 1)
- Click on the Login button from top right so that it populates the Login page.
- In Login page enter your details as below and then click Login button so that it populates Admin Dashboard page. (See Figure 2)
  - Email: admin@flinders.edu.au
  - Password: Pass123
- Click on Moderation Queues from left sidebar on Admin Dashboard to see art submissions page. There will be a list of artwork submissions that are submitted by artists.

#### A. Search/Filter Submissions
- Click on 'Status' dropdown to filter submissions by Pending, Approved, or Rejected. (See Figure 8)
- Enter a text into search bar to filter by a specific input (e.g. Submitter Name, Artworks)

#### B. Edit Artwork of an Artist
- Click on the Edit Artwork button from a particular row from the submissions list so that it will populate the details of that selected artwork on the Edit Artwork Submission page. (See Figure 4)
- Edit details (e.g. art title, description, art type, period category) and click on the 'Save & Submit' button to save new details. (See Figure 5)

**Text Input fields:** Art Title, Description, Period Category, Condition/Quality Notes, Artist/Community Name, and Location Notes that accept only String type.

**Dropdown Input fields:** Art type, Location, Location Sensitivity that accepts only selected fields.

**Image Input fields:** Browse/Upload image that accepts only .jpg, .jpeg, .png, .gif, .tiff format.

**Radio Button Inputs:** Artist Information

**Map Input field:** Add a marker to the maps to select a location.

#### C. Accept/Reject/Delete Single Artwork
- Click on one of the Accept/Reject/Delete buttons for a particular artwork submission to accept, reject or delete a single artwork submitted. (See Figure 4)
- A confirmation message will populate; select 'OK' to proceed or 'Cancel' to cancel action. (See Figure 7)

#### D. Accept/Reject/Delete Multiple Artworks
- Select multiple submissions or all submissions from the checkbox option on submission row or title row to accept/reject/delete all selected submissions. (See Figure 9)
- A confirmation message will populate, select 'OK' to proceed or 'Cancel' to cancel action. (See Figure 7)

---

**Figure 1:** Home page of Indigenous Art Atlas

![Figure 1 — Home page of Indigenous Art Atlas](./imgs/Figure1.png)

**Figure 2:** Login page of Indigenous Art Atlas

![Figure 2 — Login page of Indigenous Art Atlas](./imgs/Figure2.png)

**Figure 3:** Admin Dashboard page of Indigenous Art Atlas

![Figure 3 — Admin Dashboard page of Indigenous Art Atlas](./imgs/Figure3.png)

**Figure 4:** Moderation Queue page of Indigenous Art Atlas

![Figure 4 — Moderation Queue page of Indigenous Art Atlas](./imgs/Figure4.png)

**Figure 5:** Edit Artwork Submission page of Indigenous Art Atlas

![Figure 5 — Edit Artwork Submission page of Indigenous Art Atlas](./imgs/Figure5.png)

**Figure 6:** Admin Dashboard page bottom view of Indigenous Art Atlas

![Figure 6 — Admin Dashboard page bottom view of Indigenous Art Atlas](./imgs/Figure6.png)

**Figure 7:** Moderation Queue/Admin Submission Review page of Indigenous Art Atlas that shows a confirmation message

![Figure 7 — Moderation Queue/Admin Submission Review (confirmation)](./imgs/Figure7.png)

**Figure 8:** Moderation Queue/Admin Submission Review page of Indigenous Art Atlas sort and filter option

![Figure 8 — Moderation Queue/Admin Submission Review (sort & filter)](./imgs/Figure8.png)

**Figure 9:** Moderation Queue/Admin Submissions Review page of Indigenous Art Atlas selected multiple submissions

![Figure 9 — Moderation Queue/Admin Submissions Review (multiple selected)](./imgs/Figure9.png)

---

### 1. Overall, I found this task…

Very difficult 1 — 2 — 3 — 4 — 5 — 6 — 7 Very easy

### 2. How confident are you that you completed the task successfully?

Not at all confident 1 — 2 — 3 — 4 — 5 — 6 — 7 Extremely confident

---

## Task 4: Artist Profile & Collections Management

### Step 1: Artist Profile Management
- Log in as an artist and click on the "Go to Dashboard" button
- Access the View Profile screen by clicking "View or Update Profile".
- Artist Profile View Appear. (See Figure 10)
- Now, click on the "Edit Profile" button, and it redirects to the Edit Profile screen.
- Update profile information and click on submit.
- Change should be updated to the Artist profile.

**Figure 10:** Artist Profile View
 
![Figure 10 — Artist Profile View](./imgs/Figure10.png)

### Step 2: Artist Collections Management
- Log in as an artist and click on the "Go to Dashboard" button
- Access the My Collections screen by clicking "Manage Collections".
- Artist Collections screen appears. (See Figure 11)
- Create a new collection by clicking "+ New Collection"
- Now, open a collection, and the collection item screen appears. (See Figure 12)
- By clicking on Add artwork, you can add artwork to your collection.
- By clicking on the Remove button, you can remove a particular artwork from your collection.

**Figure 11:** Artist Collection Screen

![Figure 11 — Artist Collection Screen](./imgs/Figure11.png)

**Figure 12:** Artist Collection Add/Remove Artworks

![Figure 12 — Artist Collection Add/Remove Artworks](./imgs/Figure12.png)

---

### 1. Overall, I found this task…

Very difficult 1 — 2 — 3 — 4 — 5 — 6 — 7 Very easy

### 2. How confident are you that you completed the task successfully?

Not at all confident 1 — 2 — 3 — 4 — 5 — 6 — 7 Extremely confident

---

## System Usability Scale Questionnaire

### How much do you agree with the following statements?

#### 1. I think that I would like to use this website frequently.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 2. I found the website unnecessarily complex.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 3. I thought the website was easy to use.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 4. I think that I would need the support of a technical person to be able to use this website

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 5. I found the various functions in this website were well integrated.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 6. I thought there was too much inconsistency in this website.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 7. I would imagine that most people would learn to use this website very quickly.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 8. I found the website very cumbersome to use.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 9. I felt very confident using the website.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

#### 10. I needed to learn a lot of things before I could get going with this website.

Strongly Disagree 1 — 2 — 3 — 4 — 5 Strongly agree

---

**Please add any other comments you have about using the software in the space below:**

___________________________________________________________________________
___________________________________________________________________________
___________________________________________________________________________

