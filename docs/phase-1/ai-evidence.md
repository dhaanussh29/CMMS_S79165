# SHIPYARD CMMS - AI Development Evidence (Phase 1)

## AI Tool Configuration

### OpenCode
- **Version**: 1.19.6 (confirmed via `opencode --version`)
- **Running environment**: Ubuntu on WSL
- **Installation route**: Official OpenCode documentation, opencode.ai/docs
- **Model access**: Primary chatbot integration for code discussion and review
- **Purpose**: Repository work, project instructions, skills and MCP integration
- **Cost/Usage**: Free tier within OpenCode; model-specific costs depend on connected chatbot
- **Recorded**: Version 1.x (distinguished from v2; avoid mixing instructions)

### Chatbot (Primary)
- **Tool**: ChatGPT (GPT-6)
- **Purpose**: Requirements discussion, code explanations, test ideas, documentation review
- **Access route**: ChatGPT web/app interface
- **Model**: GPT-6 (latest available at time of use)
- **Cost/Usage**: Subscription-based; per-token pricing applies
- **Bounded scope**: Used for discussion and explanation only; all code review and decisions remain student responsibility

### Reusable Development Skill (Phase 1 Record)
- **Skill name**: "Django CMMS Model Creation with Maintenance Logic"
- **Scope**: Creating Django models for CMMS with proper validation, constraints, and maintenance trigger methods
- **Skill file**: To be created at `.ai/skills/SKILL.md` in subsequent phases
- **Purpose**: Reusable instructions for creating consistent Django models across projects
- **Documentation**: Skill will include model patterns, validation approaches, and maintenance logic methods

### AI Decision Records (Planned - Phase 6+)
Six substantive AI decision records will be created during implementation, documenting:
1. Calendar due-date calculation implementation
2. Dual-trigger OR logic design review
3. Work order state transition design
4. Database schema refinement
5. Permission enforcement design
6. Spare parts stock deduction logic

Each record will include: prompt used, AI suggestion, my evaluation (accepted/rejected), files modified, tests performed, and actual verification results.

## Evidence Strategy Summary

| Evidence Type | Status (Phase 1) | Next Steps |
|--------------|------------------|-----------|
| OpenCode v1.19.6 | ✅ Confirmed | Record in report |
| ChatGPT GPT-6 | ✅ Selected | Record in report |
| Reusable skill | 📝 Planned | Create `.ai/skills/SKILL.md` in Phase 5+ |
| Two bounded AI roles | 📝 Planned | Define Builder + Reviewer roles |
| Read-only MCP integration | 📝 Planned | Research or document fallback |
| Six AI decision records | 📝 Planned | Create during implementation phases |

## Phase 1 Deliverables Checklist

- [x] Student ID confirmed: S79165
- [x] Vessel name confirmed: Training Vessel Seri Ilmu
- [x] Assets defined: 10 assets across 3 subsystems
- [x] Maintenance plans defined: 8 plans (3c/3h/2d)
- [x] AI tools documented: OpenCode + ChatGPT
- [ ] Git repository initialized: ✅ Already exists
- [ ] Docker Compose configuration: ⏳ Phase 2
- [ ] Django project setup: ⏳ Phase 2
- [ ] Database ER diagram: ⏳ Phase 2 (documented in docs)