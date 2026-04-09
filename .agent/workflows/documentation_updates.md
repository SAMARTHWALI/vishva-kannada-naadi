---
description: documentation-integrity-workflow
---

# 📜 Documentation Integrity Workflow

Every time a feature is added, modified, or a bug is fixed, the following steps **MUST** be followed:

1. **Impact Analysis**: Identify which sections of `system_specifications.md` are affected (API, Database, Logic, UI, etc.).
2. **Database Sync**: If the change involves DB structure, update the corresponding `.sql` files in the repository immediately.
3. **Specification Update**: Modify `system_specifications.md` to reflect the current "Ground Truth" of the system.
4. **Change Tracking**: If the user explicitly asks for a changelog, update a "Version History" section at the end of the specifications.

// turbo-all
5. Verify that the documented specifications still accurately describe the working codebase.
