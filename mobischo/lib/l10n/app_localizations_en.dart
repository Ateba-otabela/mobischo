// ignore: unused_import
import 'package:intl/intl.dart' as intl;
import 'app_localizations.dart';

// ignore_for_file: type=lint

/// The translations for English (`en`).
class AppLocalizationsEn extends AppLocalizations {
  AppLocalizationsEn([String locale = 'en']) : super(locale);

  @override
  String get appName => 'Mobischo';

  @override
  String get loginTitle => 'Sign in to your account';

  @override
  String get login => 'Login';

  @override
  String get username => 'Username';

  @override
  String get password => 'Password';

  @override
  String get signIn => 'Sign in';

  @override
  String get logout => 'Log out';

  @override
  String get forgotPassword => 'Forgot password?';

  @override
  String get reset => 'reset';

  @override
  String get emptyFields => 'Please fill in all fields.';

  @override
  String get incorrectLogin => 'Incorrect login details.';

  @override
  String get connectionError => 'Connection error. Please try again.';

  @override
  String get loginServerError =>
      'The server encountered an error. Login could not be completed. Please try again later.';

  @override
  String get loginSessionError =>
      'Your session couldn\'t be saved on this device. Please try again.';

  @override
  String get defaultPasswordSecurityTitle =>
      'Security Alert: Default Password Detected';

  @override
  String get defaultPasswordSecurityMessage =>
      'Your account is still using its default password, which may increase the risk of unauthorized access to your account and the sensitive information associated with it.\n\nFor your protection, we strongly recommend changing your default password immediately to a strong, unique password.';

  @override
  String get defaultPasswordSecurityPrompt =>
      'Please choose how you would like to proceed.';

  @override
  String get changePasswordNow => 'Change Password Now';

  @override
  String get continueToDashboard => 'Continue to Dashboard';

  @override
  String get dashboard => 'Dashboard';

  @override
  String get parent => 'Parent';

  @override
  String get student => 'Student';

  @override
  String get teacher => 'Teacher';

  @override
  String get principal => 'Principal';

  @override
  String get encadreur => 'Encadreur';

  @override
  String get notifications => 'Notifications';

  @override
  String get messages => 'Messages';

  @override
  String get settings => 'Settings';

  @override
  String get profile => 'Profile';

  @override
  String get loading => 'Loading...';

  @override
  String get error => 'Error';

  @override
  String get retry => 'Retry';

  @override
  String get noData => 'No data available.';

  @override
  String get cancel => 'Cancel';

  @override
  String get delete => 'Delete';

  @override
  String get send => 'Send';

  @override
  String get close => 'Close';

  @override
  String get continueButton => 'Continue';

  @override
  String get users => 'Users';

  @override
  String get notes => 'Grades';

  @override
  String get absences => 'Absences';

  @override
  String get myChildren => 'My children';

  @override
  String get registerCall => 'Attendance register';

  @override
  String get subjects => 'Subjects';

  @override
  String get classes => 'Classes';

  @override
  String get students => 'Students';

  @override
  String get convocations => 'Summons';

  @override
  String get presence => 'Attendance';

  @override
  String get absentAttendance => 'Absent';

  @override
  String get lateAttendance => 'Late';

  @override
  String get schoolUniversity => 'School / University';

  @override
  String get home => 'Home';

  @override
  String get reports => 'Teacher reports';

  @override
  String get alerts => 'Investigation alerts';

  @override
  String get notInterested => 'Not interested?';

  @override
  String get consult => 'Consult';

  @override
  String get absencesRecordedSuccessfully => 'Absences recorded successfully';

  @override
  String get convocationRecordedSuccessfully =>
      'Convocation issued successfully';

  @override
  String get clickConsultToSeeAbsences =>
      'Click Consult to see the list of absences';

  @override
  String get clickConsultToSeeConvocations =>
      'Click Consult to see the list of convocations';

  @override
  String get chooseClassTitle => 'Choose a class';

  @override
  String get selectClassToContinue => 'Click a class to continue';

  @override
  String get teacherCalls => 'Teacher calls';

  @override
  String get convoke => 'Convene';

  @override
  String get ai => 'AI';

  @override
  String get aiGreeting =>
      'Hello 👋 I’m Mobischo AI.\nI can help you find school information and understand attendance, students, classes, and more.';

  @override
  String get aiSuggestionAttendance => 'View attendance';

  @override
  String get aiSuggestionClass => 'Information about my class';

  @override
  String get aiSuggestionHelp => 'Help';

  @override
  String get aiAssistant => 'School assistant';

  @override
  String get conversationHistory => 'Conversation history';

  @override
  String get newConversation => 'New conversation';

  @override
  String get conversations => 'Conversations';

  @override
  String get noConversations => 'No saved conversations.';

  @override
  String get loadOlderConversations => 'Load earlier conversations';

  @override
  String get genericConversation => 'Conversation';

  @override
  String get deleteConversationTooltip => 'Delete conversation';

  @override
  String get deleteConversationConfirm => 'Delete this conversation?';

  @override
  String get irreversibleAction => 'This action cannot be undone.';

  @override
  String get copied => 'Copied';

  @override
  String get copy => 'Copy';

  @override
  String get aiTyping => 'Mobischo AI is typing…';

  @override
  String get writeMessage => 'Write a message...';

  @override
  String get microphoneUnavailable => 'Microphone unavailable';

  @override
  String get createConversationError => 'Unable to create a conversation.';

  @override
  String get openConversationError => 'Unable to open this conversation.';

  @override
  String get deleteConversationError => 'Unable to delete this conversation.';

  @override
  String get sessionExpired =>
      'Your session has expired. Please sign in again.';

  @override
  String get requestFailed => 'Sorry, something went wrong. Please try again.';

  @override
  String get emptyAiResponse =>
      'I did not receive a response. Please try again.';

  @override
  String get responseTimeout =>
      'The response is taking too long. Check your connection and try again.';

  @override
  String get newConversationFallback => 'New conversation';

  @override
  String get sendTooltip => 'Send';

  @override
  String get loadingEllipsis => 'Loading...';

  @override
  String get details => 'Details';

  @override
  String get className => 'Class';

  @override
  String classCode(Object code) {
    return 'Class code: $code';
  }

  @override
  String get subject => 'Subject';

  @override
  String get studentName => 'Student';

  @override
  String get teacherName => 'Teacher';

  @override
  String get firstAndLastNames => 'First and last names';

  @override
  String get gender => 'Gender';

  @override
  String get studentCode => 'Student code';

  @override
  String get teacherCode => 'Teacher code';

  @override
  String get birthDate => 'Date of birth';

  @override
  String get birthPlace => 'Place of birth';

  @override
  String get enrollmentDate => 'Enrollment date';

  @override
  String get courseCode => 'Course code';

  @override
  String get hoursCount => 'Number of hours';

  @override
  String get coefficient => 'Coefficient';

  @override
  String get institution => 'Institution';

  @override
  String get studentList => 'Student list';

  @override
  String get studentListUpper => 'STUDENT LIST';

  @override
  String get chooseClass => 'Choose a class';

  @override
  String get tapClassToContinue => 'Tap a class to continue';

  @override
  String get retryLoadingStudents => 'Unable to load students.';

  @override
  String get noStudentsInClass => 'There are no students in this class.';

  @override
  String get searchStudents => 'Search by student name or code';

  @override
  String get filterByGender => 'Filter by gender';

  @override
  String get allStudents => 'All students';

  @override
  String get studentSearchEmpty => 'No students match these filters.';

  @override
  String get searchColleague => 'Search for a colleague';

  @override
  String get noColleagueFound => 'No colleagues found';

  @override
  String get noOtherTeacherAvailable =>
      'No other teacher is currently available at your institution.';

  @override
  String get colleagueLoadError => 'Unable to load your colleagues.';

  @override
  String get invoiceNumber => 'Invoice number';

  @override
  String get registrationLabel => 'Enrollment label';

  @override
  String get installment => 'Installment';

  @override
  String get registrationAmount => 'Enrollment amount';

  @override
  String get advance => 'Advance payment';

  @override
  String get remaining => 'Remaining balance';

  @override
  String get totalAmount => 'Total amount';

  @override
  String get schoolYear => 'School year';

  @override
  String get time => 'Time';

  @override
  String get paymentHistory => 'Payment history';

  @override
  String get invoiceHistoryDescription => 'View this invoice\'s history';

  @override
  String get viewInstitutionWebsite => 'Visit website';

  @override
  String get institutionWebsiteError =>
      'Unable to open the institution\'s website.';

  @override
  String get homeDashboardTooltip => 'Back to dashboard';

  @override
  String get newestFirst => 'Newest first';

  @override
  String get oldestFirst => 'Oldest first';

  @override
  String get sortHomework => 'Sort homework';

  @override
  String get sortMessages => 'Sort messages';

  @override
  String get allMyChildren => 'All my children';

  @override
  String get sortByChildren => 'Sort by children';

  @override
  String get noHomeworkAvailable => 'No homework is available yet.';

  @override
  String get homeworkWillAppear =>
      'Your children\'s homework will appear here once it is published.';

  @override
  String dueDate(Object date) {
    return 'Due date: $date';
  }

  @override
  String subjectAndClass(Object className, Object subject) {
    return 'Subject: $subject   Class: $className';
  }

  @override
  String get noMessagesAvailable => 'No messages are available yet.';

  @override
  String get messagesWillAppear =>
      'Messages and institution information will appear here when available.';

  @override
  String get noJustificationYet => 'No absence justification yet';

  @override
  String get noJustificationSubmitted =>
      'You have not submitted an absence justification yet.';

  @override
  String get justificationHistoryUnavailable =>
      'History is temporarily unavailable.';

  @override
  String get justifyAbsence => 'Justify an absence';

  @override
  String absenceOnDate(Object date) {
    return 'Absence on $date';
  }

  @override
  String submittedOnDate(Object date) {
    return 'Submitted on $date';
  }

  @override
  String get addDocumentOrPhoto => 'Add a document or photo';

  @override
  String get optionalSupportingDocument => 'Supporting document (optional)';

  @override
  String get fileSizeLimit => 'PDF, JPG or PNG · 10 MB maximum';

  @override
  String get selectedDocument => 'Selected document';

  @override
  String get deleteDocument => 'Delete document';

  @override
  String get sendJustification => 'Submit justification';

  @override
  String get selectAtLeastOneStudent => 'Select at least one student.';

  @override
  String get studentsToConvene => 'Students to convene';

  @override
  String get convenedStudents => 'Convened students';

  @override
  String get moreDetailsTap => 'Tap for more details';

  @override
  String get conveningReason => 'Reason for convening';

  @override
  String get description => 'Description';

  @override
  String get noStudentAvailable => 'No students available.';

  @override
  String get selectClass => 'Select a class';

  @override
  String get selectSubject => 'Select a subject';

  @override
  String get selectSubjectForHomework =>
      'Select a subject to view recent homework.';

  @override
  String get noPreviousHomework =>
      'No previous homework for this class and subject.';

  @override
  String get homeworkTitleRequired => 'A title is required.';

  @override
  String get homeworkCreationFailed => 'The homework could not be created.';

  @override
  String get homeworkCreated => 'Homework created successfully.';

  @override
  String get noAssignedClasses => 'No classes are currently assigned to you.';

  @override
  String get noAssignedSubjects => 'No subjects are currently assigned to you.';

  @override
  String get noMarksForSubject => 'No grades are available for this subject.';

  @override
  String get noMarksForNow => 'No grades are available yet.';

  @override
  String get marksNotPublished =>
      'Your grades have not been published yet. Please send your grades to the administration so they can be entered and published in the app.';

  @override
  String get marksReadOnly => 'Grades are available in read-only mode.';

  @override
  String get marksLoadError => 'Unable to load grades. Please try again.';

  @override
  String get subjectMarksLoadError => 'Unable to load grades for this subject.';

  @override
  String get marksSubjectUnavailable =>
      'Unable to load grades for this subject.';

  @override
  String get existingMark => 'Existing grade';

  @override
  String get markValue => 'Value';

  @override
  String get total => 'Total';

  @override
  String noteLabel(Object value) {
    return 'Grade: $value';
  }

  @override
  String get sequencesEvaluations => 'Assessment periods';

  @override
  String get schoolYears => 'School years';

  @override
  String get attendanceNotLoaded => 'Unable to load attendance';

  @override
  String get attendanceLoadError =>
      'An error occurred while loading attendance. Please try again.';

  @override
  String get noCallRecorded => 'No attendance call recorded';

  @override
  String get noCallForDate => 'No attendance call for this date';

  @override
  String get noCallYetForSubject =>
      'No attendance has been recorded for this subject yet.\nTap + to record the first attendance call.';

  @override
  String get noCallForSubjectDate =>
      'No attendance has been recorded for this subject on the selected date.\nChoose another date or create a new attendance call with +.';

  @override
  String presentAbsentLateCount(Object absent, Object late, Object present) {
    return 'Present: $present   Absent: $absent   Late: $late';
  }

  @override
  String get selectDate => 'Select a date';

  @override
  String get saveCallFailed => 'The attendance call could not be saved.';

  @override
  String saveCallForDate(Object date) {
    return 'Record attendance for $date';
  }

  @override
  String get noStudentsForSubject => 'No students found for this subject';

  @override
  String get present => 'Present';

  @override
  String get absenceValidated => 'Attendance validated';

  @override
  String get dateOfCall => 'Attendance date';

  @override
  String get recordedOnDate => 'Recorded on';

  @override
  String get editAbsences => 'Edit absences';

  @override
  String get callHours => 'Attendance hours';

  @override
  String get numberOfHours => 'Number of hours';

  @override
  String attendanceDate(Object date) {
    return 'Date: $date';
  }

  @override
  String get conveningDate => 'Summons date';

  @override
  String convokedOn(Object date, Object reason) {
    return 'Convened on $date for $reason';
  }

  @override
  String get convocationMessage => 'Message';

  @override
  String get noConvocations => 'No summons available.';

  @override
  String get noAssignedSubjectForConvocation =>
      'No subjects are currently assigned to you.';

  @override
  String get grades => 'Grades';

  @override
  String get marksByClass => 'Grades — Classes';

  @override
  String get marksBySubject => 'Grades — Subjects';

  @override
  String studentGrade(Object value) {
    return 'Grade: $value';
  }

  @override
  String get female => 'Female';

  @override
  String get male => 'Male';

  @override
  String get notProvided => 'Not provided';

  @override
  String get connectionIssue => 'Connection problem. Please try again.';

  @override
  String get institutionLoadError => 'Unable to load institution information.';

  @override
  String get principalDashboardLoadError => 'Unable to load the dashboard.';

  @override
  String get principalAttendanceLoadError => 'Unable to load attendance.';

  @override
  String get chooseClassToViewStudents => 'Select a class to view its students';

  @override
  String get teachers => 'Teachers';

  @override
  String get investigationAlerts => 'Investigation alerts';

  @override
  String get teacherPresence => 'Teacher attendance';

  @override
  String get teacherReports => 'Teacher reports';

  @override
  String get teacherCallHistory => 'Teacher attendance history';

  @override
  String get noDataAvailable => 'No data available';

  @override
  String get simulatedData => 'The displayed data is simulated.';

  @override
  String get teacherVerification => 'Teacher verification';

  @override
  String get prepareFutureClassCall => 'Prepare a future class attendance call';

  @override
  String get changePassword => 'Change Password';

  @override
  String get signOut => 'Log out';

  @override
  String get cameraVerification => 'Camera verification';

  @override
  String get verificationFailedRetry => 'Verification failed / Retry';

  @override
  String get attendanceDetail => 'Attendance details';

  @override
  String get attendanceRate => 'Attendance rate';

  @override
  String studentCount(Object count) {
    return '$count students';
  }

  @override
  String presentStudents(Object count) {
    return '$count present';
  }

  @override
  String absentStudents(Object count) {
    return '$count absent';
  }

  @override
  String lateStudents(Object count) {
    return '$count late';
  }

  @override
  String get welcomeInstitution => 'Your institution at your fingertips';

  @override
  String get convocationSuccess => 'Summons sent successfully';

  @override
  String get absencesSavedSuccess => 'Absences saved successfully';

  @override
  String get passwordUpdatedSuccess => 'Password changed successfully';

  @override
  String get userDetails => 'User details';

  @override
  String get accountCode => 'Code';

  @override
  String get disconnect => 'Log out';

  @override
  String get myAccount => 'My account';

  @override
  String get colleagues => 'My colleagues';

  @override
  String get allGradesRegistered => 'All your recorded grades';

  @override
  String get manageAbsencesDescription => 'Add and view absences';

  @override
  String get colleaguesListDescription => 'Your colleagues';

  @override
  String get sendAndView => 'Send and view';

  @override
  String get personalInformation => 'Your personal information';

  @override
  String get insubordination => 'Insubordination';

  @override
  String get excessiveLateness => 'Repeated lateness';

  @override
  String get violence => 'Violence';

  @override
  String get indiscipline => 'Indiscipline';

  @override
  String get otherReason => 'Other';

  @override
  String get loadingWithEllipsis => 'Loading...';

  @override
  String get codeTeaching => 'Course code';

  @override
  String get convocationDateLabel => 'Summons date';

  @override
  String get sentDate => 'Date sent';

  @override
  String get hour => 'Time';

  @override
  String get dateOfRegistration => 'Date recorded';

  @override
  String get classDateLabel => 'Class';

  @override
  String dateLabel(Object date) {
    return 'Date: $date';
  }

  @override
  String get messageLabel => 'Message';

  @override
  String get searchByName => 'Search by name';

  @override
  String get sort => 'Sort';

  @override
  String get calendarSortHint => 'Tap the calendar icon to sort';

  @override
  String get passwordMismatch => 'The new passwords do not match.';

  @override
  String get passwordChangeError => 'Could not change the password.';

  @override
  String get backButton => 'Back';

  @override
  String get currentPasswordRequired => 'Enter your current password.';

  @override
  String get newPasswordRequired => 'Enter a new password.';

  @override
  String get confirmPasswordRequired => 'Confirm your new password.';

  @override
  String get passwordMinimumLength => 'Password must be at least 8 characters.';

  @override
  String get passwordUppercaseRequired =>
      'Password must contain an uppercase letter.';

  @override
  String get passwordLowercaseRequired =>
      'Password must contain a lowercase letter.';

  @override
  String get passwordNumberRequired => 'Password must contain a number.';

  @override
  String get passwordSpecialCharacterRequired =>
      'Password must contain a special character.';

  @override
  String get passwordSpacesNotAllowed => 'Password cannot contain spaces.';

  @override
  String get passwordDefaultNotAllowed =>
      'Password cannot be the default password.';

  @override
  String get passwordRequirementsHint =>
      'At least 8 characters, including uppercase and lowercase letters, a number, and a special character. Spaces are not allowed.';

  @override
  String get clickToEdit => 'Tap to edit';

  @override
  String get clickToSignOut => 'Tap to sign out';

  @override
  String get studentListNav => 'Students';

  @override
  String get attendanceNav => 'Absences';

  @override
  String get enrollmentHistory => 'Enrollment history';

  @override
  String get schoolNews => 'Institution news';

  @override
  String get accountInformation => 'Your personal information';

  @override
  String get sendMessages => 'Send messages';

  @override
  String get viewMessages => 'View messages';

  @override
  String get sendMessagesDescription => 'Convene parents';

  @override
  String get viewMessagesDescription => 'View sent messages';

  @override
  String get conveneParents => 'Convene parents';

  @override
  String get viewStudentLists => 'View student lists';

  @override
  String get pageHome => 'Home page';

  @override
  String get secureAccount => 'Secure your account';

  @override
  String get leaveSession => 'End your session';

  @override
  String get allClasses => 'All classes';

  @override
  String get noNotifications => 'No notifications';

  @override
  String get notificationsEmpty => 'You have no notifications at the moment.';

  @override
  String get markNotificationRead => 'Mark as read';

  @override
  String get markAllNotificationsRead => 'Mark all as read';

  @override
  String get notificationUnread => 'Unread';

  @override
  String get notificationRead => 'Read';

  @override
  String get notificationLoadError => 'Unable to load notifications.';

  @override
  String get notificationClass => 'Class';

  @override
  String get notificationBellTooltip => 'Notifications';

  @override
  String get messagesEmpty => 'No messages yet.';

  @override
  String get requestFailedTryAgain => 'An error occurred. Please try again.';

  @override
  String get confirm => 'Confirm';

  @override
  String get save => 'Save';

  @override
  String get title => 'Title';

  @override
  String get newHomework => 'New homework';

  @override
  String get homeworkDescription => 'Description';

  @override
  String get homeworkDueDate => 'Due date';

  @override
  String get recordedSuccessfully => 'Saved successfully';

  @override
  String get forgotPasswordTitle => 'Forgot password';

  @override
  String get newPassword => 'New password';

  @override
  String get confirmPassword => 'Confirm password';

  @override
  String get loginName => 'Username';

  @override
  String get detailsLabel => 'Details';

  @override
  String get enrollmentHistoryPayments => 'Payment history';

  @override
  String get absenceSummaryClear =>
      'Good news! No late arrivals or absences have been recorded for this student yet.';

  @override
  String get noAbsenceOrLate => 'No late arrivals or absences';

  @override
  String get absenceListTitle => 'Absences';

  @override
  String get schoolName => 'School / University';

  @override
  String get moreRecent => 'Newest first';

  @override
  String get moreAncient => 'Oldest first';

  @override
  String get absenceDatePicker => 'Select the absence date';

  @override
  String get documentReadError => 'The selected document could not be read.';

  @override
  String get documentTooLarge => 'The document must not exceed 10 MB.';

  @override
  String get documentSelectError => 'Unable to select this document.';

  @override
  String get justificationSentSuccess => 'Justification submitted successfully';

  @override
  String get awaitingVerification => 'It is awaiting review.';

  @override
  String get backToHistory => 'Back to history';

  @override
  String get justificationSubmissionError =>
      'The justification could not be submitted. Check your connection and try again.';

  @override
  String get newJustification => 'New justification';

  @override
  String get childStepTitle => 'Select the child concerned';

  @override
  String get absenceDate => 'Absence date';

  @override
  String get reason => 'Reason';

  @override
  String get explanation => 'Explanation';

  @override
  String get absenceExplanationLabel =>
      'Briefly explain the reason for the absence *';

  @override
  String get explainChosenReason => 'Explain the selected reason.';

  @override
  String get addExplanation => 'Add an explanation.';

  @override
  String get addSomeDetails => 'Add a few details (at least 10 characters).';

  @override
  String get reasonIllness => 'Illness';

  @override
  String get reasonMedicalAppointment => 'Medical appointment';

  @override
  String get reasonFamily => 'Family reasons';

  @override
  String get reasonFamilyEmergency => 'Family emergency';

  @override
  String get reasonOther => 'Other';

  @override
  String classLabel(Object className) {
    return 'Class $className';
  }

  @override
  String get classSelectionTitle => 'Select a class';

  @override
  String get homeworkTab => 'Homework';

  @override
  String get noAbsenceRecorded =>
      'No late arrivals or absences have been recorded.';

  @override
  String get absenceDetails => 'Absence details';

  @override
  String get notice => 'Notice';

  @override
  String get schoolAnnouncement => 'Institution announcement';

  @override
  String get noSchoolNews => 'No news is available yet.';

  @override
  String get readMore => 'Read more';

  @override
  String createdOn(Object date) {
    return 'Created on $date';
  }

  @override
  String get studentDetails => 'Student details';

  @override
  String get enrollmentDetails => 'Enrollment details';

  @override
  String get courseDetails => 'Course details';

  @override
  String get courseStudents => 'Student list';

  @override
  String get subjectsLabel => 'Subjects';

  @override
  String get enrollmentHistoryTitle => 'Enrollment history';

  @override
  String get consultConvocations => 'View summons';

  @override
  String get convocationSent => 'Summons sent';

  @override
  String get hours => 'Hours';

  @override
  String get accountLogin => 'Username';

  @override
  String get genderFemale => 'Female';

  @override
  String get genderMale => 'Male';

  @override
  String get attendanceReason => 'Reason';

  @override
  String get status => 'Status';

  @override
  String get date => 'Date';

  @override
  String get resetPassword => 'Reset password';

  @override
  String get confirmNewPassword => 'Confirm new password';

  @override
  String get passwordChangeSuccess =>
      'Your password has been changed successfully.';

  @override
  String get chooseSequence => 'Choose an assessment period';

  @override
  String get chooseSchoolYear => 'Choose a school year';

  @override
  String get selectYourChild => 'Select your child';

  @override
  String get childrenLoadError => 'Unable to load your children right now.';

  @override
  String get noChildLinked => 'No child is linked to your account.';

  @override
  String get change => 'Change';

  @override
  String get chooseReason => 'Choose a reason *';

  @override
  String get selectReason => 'Select a reason.';

  @override
  String get enrollmentHistoryDetails => 'Details';

  @override
  String get messageFilter => 'Sort messages';

  @override
  String get courseLoadError => 'Unable to load your classes and subjects.';

  @override
  String get noMark => 'None';

  @override
  String get sequenceMarksNotRecorded =>
      'Grades for this assessment period have not been recorded yet.\nPlease check back later.';

  @override
  String get returnBack => 'Back';

  @override
  String get noMarksRecorded => 'No grades recorded';

  @override
  String totalCoefficients(Object value) {
    return 'Total coefficients: $value';
  }

  @override
  String totalPoints(Object value) {
    return 'Total points: $value';
  }

  @override
  String average(Object value) {
    return 'Average: $value / 20';
  }

  @override
  String get noSchoolYearAvailable => 'No school year available';

  @override
  String get yearsWillAppear => 'School years will appear here when available.';

  @override
  String get consultYearGrades => 'View this year\'s grades';

  @override
  String get noAbsenceHistory =>
      'No late arrivals or absences have been recorded for this student yet.';

  @override
  String get privateInstitution => 'Private';

  @override
  String get publicInstitution => 'Public';

  @override
  String get programs => 'Programs';

  @override
  String get universityCategory => 'University';

  @override
  String get locatedAt => 'Located in';

  @override
  String get languages => 'Languages';

  @override
  String get conveneStudents => 'Convene students';

  @override
  String get createConvocation => 'Create a summons';

  @override
  String get recentConvocations => 'Recent summons';

  @override
  String get convocationSentToStudents => 'Track summons sent to students';

  @override
  String get convocationsSent => 'Summons sent';

  @override
  String get noConvocationSent => 'No summons have been sent.';

  @override
  String get recentCall => 'Recent attendance call';

  @override
  String get alertsAndNotifications => 'Alerts and notifications';

  @override
  String get recentJustifications => 'Recent justifications';

  @override
  String get callsToday => 'Today\'s attendance calls';

  @override
  String get noAttendanceSession =>
      'No attendance sessions have been recorded.';

  @override
  String get classOverview => 'Class overview';

  @override
  String get noClassAvailable => 'No classes available.';

  @override
  String get viewMore => 'See more';

  @override
  String get recentTeacherCalls => 'Recent teacher attendance calls';

  @override
  String get classSearchEmpty => 'No classes match your search.';

  @override
  String get classesLoadError => 'Unable to load classes.';

  @override
  String get noTeacherAvailable => 'No teachers available.';

  @override
  String get teacherAttendanceLoadError =>
      'Unable to load the teacher\'s attendance.';

  @override
  String get noSessionMatchesFilters => 'No sessions match the filters.';

  @override
  String get studentDetailTitle => 'Student details';

  @override
  String get attendanceHistory => 'Attendance history';

  @override
  String get attendanceDetailTitle => 'Attendance details';

  @override
  String get reportDetail => 'Report details';

  @override
  String get rejectTeacherAttendance => 'Reject teacher attendance';

  @override
  String get noRecentInvestigationAlert => 'No recent investigation alerts.';

  @override
  String get refresh => 'Refresh';

  @override
  String get noRecentJustification => 'No recent justifications.';

  @override
  String get justificationsForReview => 'Requests submitted for review';

  @override
  String get absenceValidatedMessage => 'Absence validated';

  @override
  String get documentUnavailable => 'Document unavailable.';

  @override
  String get documentOpenError => 'Unable to open the document.';

  @override
  String get justificationDetail => 'Justification details';

  @override
  String get parentReportedAbsent => 'Parent report: Absent';

  @override
  String get openAttachedDocument => 'Open attached document';

  @override
  String get downloadAttachment => 'Download attachment';

  @override
  String get attachmentDownloaded => 'File saved in the selected folder.';

  @override
  String get attachmentDownloadFailed => 'Unable to download the attachment.';

  @override
  String get noAlertsToProcess => 'No investigation alerts to process.';

  @override
  String get teacherCallsTitle => 'Teacher attendance calls';

  @override
  String get teacherAttendanceTracking => 'Attendance call tracking';

  @override
  String get temporaryLocalAccess => 'Temporary local access';

  @override
  String get teacherCodePrompt => 'Teacher code';

  @override
  String get teacherCodeExample => 'e.g. TCH-001';

  @override
  String get identityVerified => 'Identity verified';

  @override
  String get simulatedCameraVerification => 'Simulated camera verification';

  @override
  String get startAttendanceCall => 'Start attendance call';

  @override
  String get verifyIdentity => 'Verify identity';

  @override
  String get identity => 'Identity';

  @override
  String get teacherPrincipal => 'Principal teacher';

  @override
  String get enrollmentCount => 'Enrollment';

  @override
  String get boys => 'Boys';

  @override
  String get girls => 'Girls';

  @override
  String get totalSubjects => 'Total subjects';

  @override
  String get sessionsToday => 'Sessions today';

  @override
  String get noSessionMatches => 'No attendance calls match the filters.';

  @override
  String get schoolAttendance => 'Overall attendance';

  @override
  String get classFilter => 'Class';

  @override
  String get teacherFilter => 'Teacher';

  @override
  String get reviewAttendanceAlerts =>
      'Review attendance records that require verification here.';

  @override
  String get investigationValidated =>
      'Investigation validated and attendance confirmed.';

  @override
  String get investigationUpdated => 'Investigation updated.';

  @override
  String get teacherCallsLoadError =>
      'Unable to load teacher attendance calls.';

  @override
  String get allTeachers => 'All teachers';

  @override
  String get dateNotProvided => 'Date not provided';

  @override
  String get classNotProvided => 'Class not provided';

  @override
  String get reasonNotProvided => 'Reason not provided';

  @override
  String get pendingStatus => 'Pending';

  @override
  String get validatedAbsenceStatus => 'Absence validated';

  @override
  String get rejectedStatus => 'Rejected';

  @override
  String get pendingInvestigation => 'Pending review';

  @override
  String get rejectedInvestigation => 'Investigation rejected';

  @override
  String get parentStatus => 'Parent status';

  @override
  String get teacherStatus => 'Teacher status';

  @override
  String get absenceDateLabel => 'Absence date';

  @override
  String get note => 'Note';

  @override
  String get noNote => 'No grade';

  @override
  String get validateTeacherAttendance => 'Validate teacher attendance';

  @override
  String get lateLabel => 'Late';

  @override
  String get assignedClasses => 'Assigned classes';

  @override
  String get allSchoolClasses => 'All classes at your institution';

  @override
  String classesWithSessionsToday(Object count) {
    return '$count with sessions today';
  }

  @override
  String studentNumbersSummary(Object boys, Object count, Object girls) {
    return '$count students\n$boys boys • $girls girls';
  }

  @override
  String teacherCallsRecordedToday(Object count) {
    return '$count attendance calls recorded today';
  }

  @override
  String todayAttendanceSummary(
      Object absent, Object late, Object percentage, Object present) {
    return '$present present • $absent absent • $late late\n$percentage today';
  }

  @override
  String get classAccessDescription =>
      'Access to all classes at the institution';

  @override
  String get teacherNoAttendance =>
      'No teacher attendance has been recorded for this teacher.';

  @override
  String get createConvocationTooltip => 'Create a summons';

  @override
  String get allSubjects => 'All subjects';

  @override
  String get presentStatusLabel => 'Present';

  @override
  String get absentStatusLabel => 'Absent';

  @override
  String get lateStatusLabel => 'Late';

  @override
  String get resetDate => 'Reset date';

  @override
  String get allStatuses => 'All statuses';

  @override
  String get parentReportedButMarkedPresent =>
      'The parent reported an absence, but the student was marked present.';

  @override
  String get toProcess => 'To review';

  @override
  String get boysCount => 'Boys';

  @override
  String get teacherPresenceLabel => 'Teacher attendance';

  @override
  String get totalStudents => 'Total students';

  @override
  String get studentsCountLabel => 'Students';

  @override
  String get attendanceToday => 'Attendance today';

  @override
  String get attendanceRateLabel => 'Attendance rate';

  @override
  String get todaySessionsLabel => 'Sessions today';

  @override
  String get overallAttendance => 'Overall attendance';

  @override
  String sessionsByStatus(Object absent, Object late, Object present) {
    return '$present present • $absent absent • $late late';
  }

  @override
  String sessionSummary(Object absent, Object date, Object late, Object present,
      Object teacher, Object time) {
    return '$date at $time • $teacher\n$present present • $absent absent • $late late';
  }

  @override
  String get subjectsCount => 'Total subjects';

  @override
  String get searchClass => 'Search for a class';

  @override
  String teacherCount(Object count) {
    return '$count teachers';
  }

  @override
  String get allDates => 'All dates';

  @override
  String get sessionFilterEmpty => 'No sessions match the filters.';

  @override
  String get followAllClasses => 'Tracking all classes';

  @override
  String get investigationAlert => 'Investigation alert';

  @override
  String classWithColon(Object className) {
    return 'Class: $className';
  }

  @override
  String dateWithColon(Object date) {
    return 'Date: $date';
  }

  @override
  String subjectWithCode(Object code) {
    return 'Subject $code';
  }

  @override
  String courseWithCode(Object code) {
    return 'Course $code';
  }

  @override
  String get approvedStatus => 'Approved';

  @override
  String get validationInProgress => 'Validating…';

  @override
  String get validate => 'Validate';

  @override
  String get submissionDate => 'Submission date';

  @override
  String get marksBySemesters => 'Select a sequence';

  @override
  String get marksAvailable => 'Grades available';

  @override
  String get noMarksAvailableForSequence => 'No grades available';

  @override
  String get mainMenuSubjectCount => 'Number of subjects';

  @override
  String get mainMenuChildrenCount => 'Number of children';

  @override
  String get mainMenuAttendanceTitle => 'ATTENDANCE REGISTER';

  @override
  String get mainMenuAddAndView => 'Add and view';

  @override
  String get mainMenuMessagesTitle => 'MESSAGES';

  @override
  String get mainMenuMessagesParents => 'Messages to parents';

  @override
  String get mainMenuGradesTitle => 'GRADES';

  @override
  String get mainMenuSubjectsTitle => 'SUBJECTS';

  @override
  String get mainMenuView => 'View';

  @override
  String get mainMenuHomeworkTitle => 'HOMEWORK';

  @override
  String get mainMenuHomeworkAndMessagesTitle => 'HOMEWORK AND MESSAGES';

  @override
  String get mainMenuLateAndAbsenceTitle => 'LATENESS AND ABSENCE';

  @override
  String get mainMenuSchoolingTitle => 'SCHOOLING';

  @override
  String get mainMenuJustifyAbsenceTitle => 'JUSTIFY AN ABSENCE';

  @override
  String get mainMenuSchoolTitle => 'SCHOOL / UNIVERSITY';

  @override
  String get mainMenuSchoolDescription =>
      'Discover schools, universities, and training opportunities.';

  @override
  String get mainMenuSendMessagesTitle => 'SEND MESSAGES';

  @override
  String get mainMenuConveneParents => 'Convene parents';

  @override
  String get mainMenuViewMessagesTitle => 'VIEW MESSAGES';

  @override
  String get mainMenuViewMessagesDescription => 'View sent messages';

  @override
  String get mainMenuStudentListTitle => 'STUDENT LIST';

  @override
  String get mainMenuAccountTitle => 'MY ACCOUNT';

  @override
  String get selectStudents => 'Select students';

  @override
  String selectedStudentsCount(Object selected, Object total) {
    return '$selected / $total students selected';
  }

  @override
  String get deselectAll => 'Deselect all';

  @override
  String get selectAll => 'Select all';

  @override
  String get selectStudentAndCompleteFields =>
      'Select at least one student and complete all fields';

  @override
  String get convocationSaved => 'Summons saved successfully';

  @override
  String get convocationSaveFailed =>
      'We couldn\'t create the convocation. Please try again later.';

  @override
  String get convocationNetworkError =>
      'Unable to connect. Check your internet connection and try again.';

  @override
  String get noConvocationForClass =>
      'There are no summons for this class yet.';

  @override
  String get createConvocationWithButton =>
      'You can create a new summons with the + button.';

  @override
  String get noStudentsAvailable => 'No students available.';

  @override
  String convocationDateReason(Object date, Object reason) {
    return 'Summoned on $date for $reason';
  }

  @override
  String get attendanceSaveFailed => 'Could not save the attendance register.';

  @override
  String get institutionType => 'Institution type';

  @override
  String get universityCategoryPlural => 'Universities';

  @override
  String get searchInstitutions => 'Search institutions';

  @override
  String get institutionsLoadError => 'Unable to load institutions right now.';

  @override
  String get noInstitutionFound => 'No institution found';

  @override
  String get featuredInstitutions => 'Featured institutions';

  @override
  String get all => 'All';

  @override
  String get selectOnlyStudentsToConvene =>
      'Select only the students to be summoned';

  @override
  String get continueAction => 'Continue';

  @override
  String get noSequencesAvailable => 'No assessment periods available';

  @override
  String get sequencesLoadError =>
      'Unable to load assessment periods. Please try again.';

  @override
  String get sequencesWillAppear =>
      'Assessment periods will appear here when available.';

  @override
  String get noSubjectsAvailable => 'No subjects available';

  @override
  String get subjectsWillAppear => 'This student\'s subjects will appear here.';

  @override
  String get noEnrollmentYet => 'No enrollment yet';

  @override
  String get enrollmentDetailsWillAppear =>
      'Tuition fees for this child have not been recorded yet. Once payment is completed, enrollment information will appear here.';

  @override
  String get welcomeConsultWithoutStress => 'CHECK WITHOUT STRESS';

  @override
  String get welcomeStayConnected => 'STAY CONNECTED';

  @override
  String get welcomeSignIn => 'SIGN IN';

  @override
  String get welcomeTagline => 'Your school within reach';

  @override
  String get convocationTitle => 'Summons';
}
