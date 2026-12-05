Release song: https://youtu.be/FIRpeyIbHHE

tirreno announces v1.0.0-alpha

We are thrilled to announce that, after more than 8,500 commits,
tirreno v1.0.0-alpha is here. The application's core functionality
is stable and ready to help make systems more secure by monitoring
and controlling user and agent activity.

This release brings an improved test suite, important security improvements,
removal of the email library dependency, an hourly retention policy,
removal of database extensions, improved co-operator and RBAC handling,
forced session closure after a password reset, and minor bug fixes.

We would like to thank Yeting Li of the Institute of Information Engineering
(Chinese Academy of Sciences) for reporting an unsanitized, user-supplied ruleUid
parameter that an authenticated operator could have used to execute a local PHP file.
This release includes a fix (CVE pending).
