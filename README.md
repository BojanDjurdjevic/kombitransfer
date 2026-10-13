# KombiTransfer — Passenger Transport Booking Application

A full-stack web application for searching and booking passenger transfers between Serbia and European destinations.

Built as a portfolio project with a custom PHP backend and a Vue.js frontend, focusing on booking workflows, database operations, and administration.

**Live Demo:** https://kombitransfer.com/

## Tech Stack

**Backend**
- PHP (OOP, custom MVC architecture)
- MySQL and PDO
- REST-style API
- Composer
- PHPMailer

**Frontend**
- Vue 3 (Composition API)
- JavaScript
- Vuetify
- Axios
- Vite

## Main Features

### Customer
- Search available transfers by destination and travel date
- Book one-way and return journeys
- Manage existing reservations
- Receive booking confirmations and PDF vouchers

### Administration
- View and manage reservations
- Assign drivers to transfers
- Manage routes, cities and departure schedules
- Check availability and fully booked dates
- Communicate through an integrated chat feature

## Architecture

The application uses two separate parts:

- `backend/` — Custom PHP MVC application exposing API endpoints, with PDO for database access
- `frontend/` — Vue.js single-page application using Vuetify for its interface

Unlike projects built with Laravel, the backend uses a custom architecture to handle routing, controllers, database operations, sessions and business logic.

## Project Goals

This project was created to practise full-stack application development without relying on a PHP framework.

Key learning areas included:

- Designing a custom PHP API
- Working with relational databases using PDO
- Connecting a Vue.js SPA to a PHP backend
- Implementing booking and availability workflows
- Handling authentication and administrative operations
- Deploying a full-stack application

## Live Application

Visit **https://kombitransfer.com/** to explore the application.

## Project Status

Portfolio project developed for learning and demonstrating practical PHP and Vue.js skills.

## Author

**Bojan Đurđević**

GitHub: https://github.com/BojanDjurdjevic
