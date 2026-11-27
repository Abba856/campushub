# CampusHub Database ERD

```mermaid
erDiagram
  INSTITUTIONS ||--o{ USERS : contains
  INSTITUTIONS ||--o{ FACULTIES : contains
  FACULTIES ||--o{ DEPARTMENTS : contains
  DEPARTMENTS ||--o{ COURSES : contains
  USERS ||--o{ USER_ROLES : assigned
  ROLES ||--o{ USER_ROLES : defines
  USERS ||--o{ POSTS : authors
  POSTS ||--o{ POST_COMMENTS : has
  POSTS ||--o{ POST_REACTIONS : receives
  USERS ||--o{ CONVERSATION_MEMBERS : participates
  CONVERSATIONS ||--o{ MESSAGES : contains
  MESSAGES ||--o{ MESSAGE_RECEIPTS : tracked_by
  INSTITUTIONS ||--o{ GROUPS : contains
  GROUPS ||--o{ GROUP_MEMBERS : has
  USERS ||--o{ FILES : uploads
  FILES ||--o{ FILE_SHARES : shared_as
  INSTITUTIONS ||--o{ ANNOUNMENTS : publishes
  ANNOUNCEMENTS ||--o{ ANNOUNCEMENT_TARGETS : targets
  USERS ||--o{ NOTIFICATIONS : receives
  INSTITUTIONS ||--o{ EVENTS : organizes
  EVENTS ||--o{ EVENT_REGISTRATIONS : receives
  USERS ||--o{ ACTIVITY_LOGS : creates
```
