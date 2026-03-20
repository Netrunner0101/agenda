# RHCSA EX200 Exam Simulator

A comprehensive command-line exam preparation tool for the **Red Hat Certified System Administrator (RHCSA) EX200 v10** certification.

## Features

- **198 tasks** across 27 categories covering all 9 EX200 v10 exam domains
- **Multiple study modes**: Learn, Practice, Quick Practice, Full Mock Exam, Adaptive (SM-2 spaced repetition)
- **Automatic validation** - checks your system configuration after each task
- **Progress tracking** with SQLite-backed results database
- **Reboot simulation** with persistence validation
- **Safe** - validation is read-only, does not modify your system

## Quick Start

```bash
# 1. Setup the environment
chmod +x setup.sh
./setup.sh

# 2. Run the simulator (requires root for validation)
sudo python3 rhcsa_simulator.py
```

## Study Modes

| Mode | Command | Description |
|------|---------|-------------|
| Interactive Menu | `sudo python3 rhcsa_simulator.py` | Full menu-driven interface |
| Quick Practice | `sudo python3 rhcsa_simulator.py --quick` | 5 random tasks |
| Quick (category) | `sudo python3 rhcsa_simulator.py --quick lvm` | 5 tasks from a specific category |
| Full Exam | `sudo python3 rhcsa_simulator.py --exam` | Timed mock exam (15-20 tasks) |
| Learn Mode | `sudo python3 rhcsa_simulator.py --learn` | Domain-based study with hints |
| Practice | `sudo python3 rhcsa_simulator.py --practice lvm` | Focused category practice |
| Adaptive | `sudo python3 rhcsa_simulator.py --adaptive` | SM-2 driven weak-area practice |
| List Categories | `python3 rhcsa_simulator.py --list-categories` | Show all available categories |

## Exam Domains Covered

1. Understand and use essential tools
2. Create simple shell scripts
3. Operate running systems
4. Configure local storage
5. Create and configure file systems
6. Deploy, configure, and maintain systems
7. Manage basic networking
8. Manage users and groups
9. Manage security

## Requirements

- Python 3.6+ (standard library only, no external dependencies)
- Linux system (RHEL/Rocky/Alma recommended for realistic practice)
- Root access for task validation

## Credits

Based on [rhcsa-simulator](https://github.com/AustinNicely/rhcsa-simulator) by Austin Nicely.
