# 🃏 Online Uno Game

This project is a full-stack web application for playing Uno online.  
It was built using Laravel (backend) and React (frontend) with a focus on real-time game logic and user interaction.

---

## 🚀 Features

- User authentication (register & login)
- Create and join game lobbies
- Full Uno game logic:
  - Valid card rules (color & number)
  - Draw cards if no valid move
  - Wild card color selection
  - +2 / +4 stacking
  - Automatic penalties if "UNO" is not called
- Turn-based gameplay with dynamic state updates

---

## 🛠️ Tech Stack

**Frontend**
- React

**Backend**
- Laravel

**Database**
- MySQL / SQL

---

## 🎮 Gameplay Overview

- Each player starts with 7 cards  
- Random starting player  
- Turn-based gameplay in clockwise direction  
- Goal: be the first player with no cards left  

---

## ⚙️ Setup (Docker)

> Optional: Run the project using Docker

### Requirements
- Docker Desktop
- WSL / Ubuntu (recommended)

### Start project

```bash
docker compose -f compose.dev.yaml up -d
