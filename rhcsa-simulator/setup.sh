#!/bin/bash
#
# RHCSA Simulator - Quick Setup Script
#
# Sets up the RHCSA practice environment without requiring
# a full system install. Works on any Linux distribution.
#

set -e

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BOLD='\033[1m'
NC='\033[0m'

echo -e "${BOLD}=========================================${NC}"
echo -e "${BOLD} RHCSA EX200 Simulator - Environment Setup${NC}"
echo -e "${BOLD}=========================================${NC}"
echo

# Check Python 3
echo -n "Checking Python 3... "
if command -v python3 &>/dev/null; then
    PYTHON_VERSION=$(python3 -c 'import sys; print(".".join(map(str, sys.version_info[:2])))')
    echo -e "${GREEN}Found Python ${PYTHON_VERSION}${NC}"
else
    echo -e "${RED}Not found!${NC}"
    echo "Please install Python 3.6+ to use the simulator."
    exit 1
fi

# Ensure data directories exist
echo -n "Creating data directories... "
mkdir -p "$SCRIPT_DIR/data/results"
echo -e "${GREEN}Done${NC}"

# Make main script executable
echo -n "Setting permissions... "
chmod +x "$SCRIPT_DIR/rhcsa_simulator.py"
echo -e "${GREEN}Done${NC}"

# Verify the simulator loads correctly
echo -n "Verifying simulator... "
if python3 "$SCRIPT_DIR/rhcsa_simulator.py" --version &>/dev/null; then
    VERSION=$(python3 "$SCRIPT_DIR/rhcsa_simulator.py" --version 2>&1)
    echo -e "${GREEN}OK (${VERSION})${NC}"
else
    echo -e "${YELLOW}Warning: Could not verify (may need root for full functionality)${NC}"
fi

# List available categories
echo
echo -e "${BOLD}Available task categories:${NC}"
python3 "$SCRIPT_DIR/rhcsa_simulator.py" --list-categories 2>/dev/null || echo -e "${YELLOW}  (Run with sudo to see full category list)${NC}"

echo
echo -e "${BOLD}=========================================${NC}"
echo -e "${GREEN}Setup complete!${NC}"
echo -e "${BOLD}=========================================${NC}"
echo
echo -e "Usage:"
echo -e "  ${BOLD}sudo python3 $SCRIPT_DIR/rhcsa_simulator.py${NC}           # Interactive menu"
echo -e "  ${BOLD}sudo python3 $SCRIPT_DIR/rhcsa_simulator.py --quick${NC}   # 5 random tasks"
echo -e "  ${BOLD}sudo python3 $SCRIPT_DIR/rhcsa_simulator.py --exam${NC}    # Full mock exam"
echo -e "  ${BOLD}sudo python3 $SCRIPT_DIR/rhcsa_simulator.py --learn${NC}   # Study mode"
echo -e "  ${BOLD}sudo python3 $SCRIPT_DIR/rhcsa_simulator.py --help${NC}    # All options"
echo
echo -e "${YELLOW}Note: Most features require root (sudo) to validate system state.${NC}"
