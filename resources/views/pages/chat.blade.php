@extends('layouts.app')

@section('title', 'Chat')
@section('page-title', '')

@push('styles')
<style>
    /* Creativo Chat — Nocturne design, implemented in Blade */
    .chat-page {
        color: var(--text-primary);
    }

    .chat-panel {
        display: grid;
        grid-template-columns: minmax(285px, 34%) minmax(0, 1fr);
        min-height: 540px;
        height: min(760px, calc(100vh - 205px));
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 22px;
        background: var(--bg-surface);
    }

    .chat-list-pane {
        display: flex;
        min-width: 0;
        min-height: 0;
        flex-direction: column;
        border-right: 1px solid var(--border);
        background: var(--bg-surface);
    }

    .chat-search-wrap {
        position: relative;
        padding: 13px;
        border-bottom: 1px solid var(--border);
    }

    .chat-search-icon {
        position: absolute;
        top: 50%;
        left: 27px;
        width: 16px;
        height: 16px;
        color: var(--text-muted);
        transform: translateY(-50%);
        pointer-events: none;
    }

    .chat-search-input {
        width: 100%;
        height: 42px;
        padding: 0 13px 0 39px;
        border: 1px solid var(--border);
        border-radius: 12px;
        outline: none;
        background: var(--bg-raised);
        color: var(--text-primary);
        font-size: 12px;
    }

    .chat-search-input:focus,
    .chat-message-input:focus,
    .chat-report-textarea:focus {
        border-color: #5865f2;
        box-shadow: 0 0 0 2px rgba(88, 101, 242, .18);
    }

    .chat-search-input::placeholder,
    .chat-message-input::placeholder,
    .chat-report-textarea::placeholder {
        color: var(--text-muted);
    }

    .chat-conversation-list {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
    }

    .chat-conversation-item {
        display: flex;
        width: 100%;
        min-height: 86px;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 14px;
        border: 0;
        border-bottom: 1px solid var(--border);
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
        transition: background .15s ease;
    }

    .chat-conversation-item:hover {
        background: rgba(255, 255, 255, .035);
    }

    .chat-conversation-item.is-active {
        background: #34343d;
    }

    .chat-conversation-item.is-unread:not(.is-active) {
        background: rgba(29, 155, 240, .07);
    }

    .chat-avatar {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 50%;
        background: #30313a;
        color: #f2f3f5;
        font-size: 14px;
        font-weight: 750;
    }

    .chat-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .chat-avatar.chat-avatar-small {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 11px;
    }

    .chat-conversation-copy {
        min-width: 0;
        flex: 1;
    }

    .chat-conversation-top,
    .chat-conversation-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
    }

    .chat-conversation-name {
        overflow: hidden;
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-conversation-time {
        flex: 0 0 auto;
        color: var(--text-muted);
        font-size: 10px;
    }

    .chat-conversation-handle {
        overflow: hidden;
        margin-top: 3px;
        color: var(--text-muted);
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-conversation-preview {
        overflow: hidden;
        margin-top: 7px;
        color: var(--text-secondary);
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-unread-count {
        display: inline-flex;
        min-width: 20px;
        height: 20px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 0 6px;
        border-radius: 999px;
        background: #f23f42;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
    }

    .chat-room-pane {
        display: flex;
        min-width: 0;
        min-height: 0;
        height: 100%;
        overflow: hidden;
        flex-direction: column;
        background: var(--bg-surface);
    }

    /* The room itself must also be a flex column so messages expand and
       the composer stays pinned to the bottom of the panel. */
    .chat-room-content {
        display: flex;
        width: 100%;
        height: 100%;
        min-width: 0;
        min-height: 0;
        flex: 1 1 auto;
        flex-direction: column;
        overflow: hidden;
    }

    #chatComposerArea {
        flex: 0 0 auto;
    }

    .chat-room-empty,
    .chat-list-empty,
    .chat-loading-state,
    .chat-error-state {
        display: flex;
        min-height: 220px;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 28px;
        color: var(--text-muted);
        text-align: center;
    }

    .chat-empty-icon {
        display: grid;
        width: 56px;
        height: 56px;
        margin-bottom: 14px;
        place-items: center;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: var(--bg-raised);
        color: #b5bac1;
    }

    .chat-empty-icon svg {
        width: 25px;
        height: 25px;
    }

    .chat-empty-title {
        margin: 0;
        color: var(--text-primary);
        font-size: 14px;
        font-weight: 750;
    }

    .chat-empty-description {
        max-width: 330px;
        margin: 7px 0 0;
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.65;
    }

    .chat-room-header {
        display: flex;
        min-height: 68px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 15px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-surface);
    }

    .chat-room-person {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
    }

    .chat-room-person-copy {
        min-width: 0;
    }

    .chat-room-person-top {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 9px;
    }

    .chat-room-person-name {
        overflow: hidden;
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-room-person-meta {
        overflow: hidden;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .chat-profile-link {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 4px;
        color: #1d9bf0;
        font-size: 10px;
        font-weight: 750;
    }

    .chat-profile-link:hover {
        text-decoration: underline;
    }

    .chat-room-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 6px;
    }

    .chat-action-button,
    .chat-back-button {
        display: inline-flex;
        min-height: 37px;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0 11px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: var(--bg-raised);
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .15s ease;
    }

    .chat-action-button:hover,
    .chat-back-button:hover {
        background: #303039;
        color: #fff;
    }

    .chat-action-button.is-blocked {
        background: rgba(240, 178, 50, .12);
        color: #f0b232;
    }

    .chat-action-button.is-danger:hover {
        color: #f23f42;
    }

    .chat-action-button.is-delete:hover {
        background: rgba(242, 63, 66, .12);
        color: #ff777a;
    }

    .chat-action-button svg,
    .chat-back-button svg {
        width: 15px;
        height: 15px;
    }

    .chat-back-button {
        display: none;
        width: 38px;
        min-width: 38px;
        padding: 0;
    }

    .chat-messages {
        display: flex;
        min-height: 0;
        flex: 1 1 auto;
        flex-direction: column;
        gap: 13px;
        overflow-y: auto;
        padding: 18px;
        background: #151518;
    }

    .chat-date-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 11px;
        margin: 5px 0 2px;
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 650;
    }

    .chat-date-divider::before,
    .chat-date-divider::after {
        width: min(22%, 90px);
        height: 1px;
        background: var(--border);
        content: '';
    }

    .chat-message-row {
        display: flex;
        width: 100%;
        align-items: flex-end;
        gap: 8px;
    }

    .chat-message-row.is-mine {
        justify-content: flex-end;
    }

    .chat-message-bubble {
        position: relative;
        display: flex;
        width: fit-content;
        max-width: min(76%, 560px);
        flex-direction: column;
        padding: 7px 10px 6px;
        border: 1px solid var(--border);
        border-radius: 15px 15px 15px 5px;
        background: var(--bg-raised);
        color: var(--text-primary);
    }

    .chat-message-row.is-mine .chat-message-bubble {
        border-color: #5865f2;
        border-radius: 15px 15px 5px 15px;
        background: #5865f2;
        color: #fff;
    }

    .chat-message-action-wrap {
        position: absolute;
        z-index: 20;
        top: 3px;
        right: 3px;
    }

    .chat-message-action-wrap::before {
        content: '';
        position: absolute;
        inset: -5px;
        z-index: 0;
        border-radius: 11px;
        background: rgba(53, 65, 210, .36);
        filter: blur(7px);
        opacity: 0;
        pointer-events: none;
        transition: opacity .14s ease;
    }

    .chat-message-bubble:hover .chat-message-action-wrap::before,
    .chat-message-bubble:focus-within .chat-message-action-wrap::before {
        opacity: 1;
    }

    .chat-message-action-trigger {
        display: grid;
        width: 27px;
        height: 24px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 8px;
        position: relative;
        z-index: 1;
        background: rgba(48, 60, 205, .92);
        box-shadow: 0 2px 9px rgba(24, 32, 140, .3);
        color: #fff;
        opacity: 0;
        pointer-events: none;
        cursor: pointer;
        backdrop-filter: blur(9px);
        -webkit-backdrop-filter: blur(9px);
        transition: opacity .14s ease, background .14s ease;
    }

    .chat-message-bubble:hover .chat-message-action-trigger,
    .chat-message-bubble:focus-within .chat-message-action-trigger,
    .chat-message-row.is-actions-visible .chat-message-action-trigger,
    .chat-message-row .chat-message-action-wrap.is-open .chat-message-action-trigger {
        opacity: 1;
        pointer-events: auto;
    }

    .chat-message-row.is-mine .chat-message-action-trigger:hover,
    .chat-message-row.is-mine .chat-message-action-wrap.is-open .chat-message-action-trigger {
        background: rgba(25,30,93,.72);
    }

    .chat-message-action-trigger svg {
        width: 17px;
        height: 17px;
    }

    .chat-message-action-menu {
        position: absolute;
        top: 28px;
        right: 0;
        display: none;
        z-index: 8;
        width: 145px;
        padding: 5px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 11px;
        background: rgba(28,29,37,.96);
        box-shadow: 0 10px 28px rgba(0,0,0,.32);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }

    .chat-message-action-wrap.is-open .chat-message-action-menu {
        display: grid;
        gap: 3px;
    }

    .chat-message-action-item {
        display: flex;
        width: 100%;
        min-height: 34px;
        align-items: center;
        gap: 9px;
        padding: 0 9px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #f0f0f4;
        font-size: 11px;
        text-align: left;
        cursor: pointer;
    }

    .chat-message-action-item:hover { background: rgba(255,255,255,.09); }
    .chat-message-action-item.is-danger { color: #ff8588; }
    .chat-message-action-item svg { width: 14px; height: 14px; }

    .chat-message-row.is-mine .chat-message-bubble:has(.chat-message-action-wrap.is-open)::after {
        position: absolute;
        top: 0;
        right: 0;
        width: 42px;
        height: 34px;
        border-radius: 0 14px 0 14px;
        background: rgba(23,27,94,.24);
        content: '';
        filter: blur(5px);
        pointer-events: none;
    }

    .chat-message-edit-form { display: grid; gap: 7px; min-width: min(260px, 65vw); }
    .chat-message-edit-input {
        width: 100%; min-height: 64px; resize: vertical; padding: 8px 9px;
        border: 1px solid rgba(255,255,255,.35); border-radius: 9px;
        outline: none; background: rgba(20,22,65,.24); color: #fff;
        font: inherit; font-size: 12px; line-height: 1.45;
    }
    .chat-message-edit-actions { display: flex; justify-content: flex-end; gap: 6px; }
    .chat-message-edit-actions button {
        min-height: 27px; padding: 0 9px; border: 0; border-radius: 7px;
        background: rgba(255,255,255,.16); color: #fff; font-size: 10px; font-weight: 750; cursor: pointer;
    }
    .chat-message-edit-actions button[type="submit"] { background: #fff; color: #4652cf; }
    .chat-message-edited { margin-left: 3px; color: rgba(255,255,255,.67); font-size: 8px; font-style: italic; }
    .chat-message-row:not(.is-mine) .chat-message-edited { color: var(--text-muted); }
    .chat-message-body.is-deleted { color: rgba(255,255,255,.66); font-style: italic; }
    .chat-message-row:not(.is-mine) .chat-message-body.is-deleted { color: var(--text-muted); }

    .chat-message-body {
        margin: 0;
        overflow-wrap: anywhere;
        color: inherit;
        font-size: 12px;
        line-height: 1.4;
        white-space: pre-wrap;
    }

    .chat-message-attachment {
        display: block;
        max-width: min(100%, 360px);
        max-height: 260px;
        margin-top: 3px;
        border-radius: 10px;
        background: rgba(0, 0, 0, .18);
        object-fit: contain;
    }

    .chat-message-video { display: block; width: min(100%, 390px); max-height: 280px; margin-top: 4px; border-radius: 10px; background: #09090c; }
    .chat-message-audio { display: block; width: min(100%, 340px); max-width: 100%; margin-top: 5px; }
    .chat-attachment-media-wrap { display: grid; justify-items: start; gap: 5px; margin-top: 3px; }
    .chat-attachment-media-tools { display: flex; justify-content: flex-end; width: 100%; }
    .chat-attachment-filecard {
        display: flex; min-width: min(250px, 68vw); max-width: 360px; align-items: center; gap: 10px;
        margin-top: 4px; padding: 10px; border: 1px solid rgba(255,255,255,.16); border-radius: 11px;
        background: rgba(0,0,0,.13); color: inherit; text-decoration: none;
    }
    .chat-attachment-fileicon {
        display: grid; width: 38px; height: 42px; flex: 0 0 38px; place-items: center;
        border-radius: 8px; background: rgba(255,255,255,.13); color: inherit; font-size: 9px; font-weight: 850;
    }
    .chat-attachment-filecopy { display: grid; min-width: 0; flex: 1; gap: 3px; }
    .chat-attachment-filename { overflow: hidden; font-size: 11px; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
    .chat-attachment-filesize { color: rgba(255,255,255,.67); font-size: 9px; }
    .chat-message-row:not(.is-mine) .chat-attachment-filesize { color: var(--text-muted); }
    .chat-attachment-download { display: grid; width: 29px; height: 29px; flex: 0 0 29px; place-items: center; border-radius: 8px; background: rgba(255,255,255,.13); }
    .chat-attachment-download svg { width: 15px; height: 15px; }
    .chat-attachment-file-actions { display: flex; flex: 0 0 auto; align-items: center; gap: 5px; }

    .chat-message-meta {
        display: flex;
        min-height: 11px;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        margin-top: 3px;
    }

    .chat-message-time {
        margin: 0;
        color: rgba(255, 255, 255, .72);
        font-size: 9px;
        line-height: 1;
    }

    .chat-message-row:not(.is-mine) .chat-message-time {
        color: var(--text-muted);
    }

    .chat-message-receipt {
        display: inline-flex;
        width: 15px;
        height: 12px;
        flex: 0 0 15px;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, .82);
    }

    .chat-message-receipt svg {
        display: block;
        width: 15px;
        height: 12px;
        overflow: visible;
    }

    .chat-message-receipt.is-delivered {
        color: rgba(255, 255, 255, .92);
    }

    .chat-message-receipt.is-read {
        color: #9bd0ff;
    }

    .chat-message-receipt.is-pending {
        color: rgba(255, 255, 255, .7);
    }

    .chat-composer-wrap {
        padding: 12px;
        border-top: 1px solid var(--border);
        background: var(--bg-surface);
    }

    .chat-attachment-preview {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 2px 10px;
        color: var(--text-secondary);
        font-size: 11px;
    }

    .chat-attachment-preview img {
        width: 46px;
        height: 46px;
        border: 1px solid var(--border);
        border-radius: 9px;
        object-fit: cover;
    }

    .chat-attachment-preview video { width: 74px; max-height: 54px; border-radius: 8px; background: #09090c; }
    .chat-attachment-preview audio { width: min(230px, 55vw); height: 34px; }
    .chat-attachment-preview-copy { display: grid; min-width: 0; gap: 3px; }
    .chat-attachment-preview-name { overflow: hidden; max-width: min(52vw, 360px); color: var(--text-primary); font-size: 10px; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
    .chat-attachment-preview-meta { color: var(--text-muted); font-size: 9px; }

    .chat-remove-attachment {
        padding: 5px 8px;
        border: 0;
        border-radius: 8px;
        background: rgba(242, 63, 66, .1);
        color: #f23f42;
        font-size: 10px;
        font-weight: 750;
        cursor: pointer;
    }

    .chat-composer-row {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .chat-attach-button,
    .chat-send-button {
        display: grid;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: var(--bg-raised);
        color: var(--text-secondary);
        cursor: pointer;
        transition: .15s ease;
    }

    .chat-attach-button:hover {
        background: #303039;
        color: #fff;
    }

    .chat-attach-button svg,
    .chat-send-button svg {
        width: 19px;
        height: 19px;
    }

    .chat-message-input {
        width: 100%;
        min-width: 0;
        height: 44px;
        padding: 0 16px;
        border: 1px solid var(--border);
        border-radius: 999px;
        outline: none;
        background: var(--bg-raised);
        color: var(--text-primary);
        font-size: 13px;
    }

    .chat-send-button {
        background: #5865f2;
        color: #fff;
    }

    .chat-send-button:hover {
        background: #4752c4;
    }

    .chat-send-button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .chat-blocked-banner {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 15px;
        border-top: 1px solid rgba(242, 63, 66, .2);
        background: rgba(242, 63, 66, .08);
        color: #f0787b;
        font-size: 11px;
        line-height: 1.5;
        text-align: center;
    }

    .chat-blocked-banner svg {
        width: 17px;
        height: 17px;
        flex: 0 0 auto;
    }

    .chat-toast {
        position: fixed;
        z-index: 80;
        right: 22px;
        bottom: 24px;
        max-width: min(420px, calc(100vw - 32px));
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #232328;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .35);
        color: var(--text-primary);
        font-size: 12px;
        line-height: 1.5;
    }

    .chat-toast.is-error {
        border-color: rgba(242, 63, 66, .5);
        color: #ff9a9c;
    }

    .chat-modal-backdrop {
        position: fixed;
        z-index: 90;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(0, 0, 0, .68);
    }

    .chat-report-modal {
        width: min(100%, 460px);
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 22px;
        background: var(--bg-surface);
        box-shadow: 0 16px 48px rgba(0, 0, 0, .45);
    }

    .chat-report-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .chat-report-heading h2 {
        margin: 0;
        color: var(--text-primary);
        font-size: 17px;
        font-weight: 800;
    }

    .chat-report-close {
        display: grid;
        width: 35px;
        height: 35px;
        place-items: center;
        border: 0;
        border-radius: 10px;
        background: var(--bg-raised);
        color: var(--text-secondary);
        cursor: pointer;
    }

    .chat-report-textarea {
        width: 100%;
        min-height: 125px;
        resize: vertical;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 12px;
        outline: none;
        background: var(--bg-raised);
        color: var(--text-primary);
        font: inherit;
        font-size: 13px;
        line-height: 1.55;
    }

    .chat-report-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 15px;
    }

    .chat-report-button {
        min-height: 42px;
        padding: 0 15px;
        border: 0;
        border-radius: 11px;
        background: var(--bg-raised);
        color: var(--text-primary);
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
    }

    .chat-report-button.is-submit {
        background: #f23f42;
        color: #fff;
    }

    .chat-primary-retry {
        min-height: 37px;
        margin-top: 13px;
        padding: 0 13px;
        border: 0;
        border-radius: 10px;
        background: #5865f2;
        color: #fff;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .chat-hidden {
        display: none !important;
    }

    @media (max-width: 900px) {
        .chat-panel {
            grid-template-columns: minmax(260px, 38%) minmax(0, 1fr);
        }

        .chat-room-actions .chat-action-label {
            display: none;
        }

        .chat-action-button {
            width: 38px;
            padding: 0;
        }
    }

    @media (max-width: 700px) {
        .chat-panel {
            display: block;
            height: max(470px, calc(100dvh - 250px));
            min-height: 470px;
            border-radius: 18px;
        }

        .chat-list-pane,
        .chat-room-pane,
        .chat-room-content {
            width: 100%;
            height: 100%;
        }

        .chat-list-pane.is-mobile-hidden,
        .chat-room-pane.is-mobile-hidden {
            display: none;
        }

        .chat-list-pane {
            border-right: 0;
        }

        .chat-conversation-item {
            min-height: 82px;
            padding: 12px;
        }

        .chat-room-header {
            min-height: 65px;
            padding: 9px 10px;
        }

        .chat-back-button {
            display: inline-flex;
        }

        .chat-room-person {
            gap: 8px;
        }

        .chat-room-actions {
            gap: 5px;
        }

        .chat-action-button {
            width: 35px;
            min-height: 35px;
            border-radius: 10px;
        }

        .chat-messages {
            padding: 13px 10px;
            gap: 11px;
        }

        .chat-message-bubble {
            max-width: 84%;
            padding: 7px 9px 6px;
        }

        .chat-message-body {
            font-size: 12px;
        }

        .chat-message-action-trigger {
            display: none !important;
        }
        .chat-message-bubble { -webkit-touch-callout: none; user-select: none; touch-action: pan-y; }
        .chat-message-action-menu { width: 152px; }

        /* Mobile: long-press opens the menu directly, without the ellipsis button. */
        .chat-message-action-wrap.is-open .chat-message-action-trigger {
            display: none;
        }

        .chat-message-action-wrap.is-open .chat-message-action-menu {
            display: grid;
            top: 0;
            right: 0;
        }

        .chat-composer-wrap {
            padding: 9px;
        }

        .chat-attach-button,
        .chat-send-button {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
        }

        .chat-message-input {
            height: 41px;
            padding: 0 13px;
            font-size: 12px;
        }

        .chat-toast {
            right: 12px;
            bottom: 82px;
        }
    }

    /* ============================================
    CHAT EDGE-TO-EDGE
    ============================================ */

    body:has(#creativoChat) .page-content {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
    }

    #creativoChat {
        width: 100%;
        height: calc(100dvh - 66px);
        margin: 0;
    }

    #chatPanel {
        width: 100%;
        height: 100%;
        min-height: 0;
        border-radius: 0;
    }

    /* ============================================
    MOBILE CHAT LAYOUT
    ============================================ */

    @media (max-width: 700px) {
        body:has(#creativoChat) .page-content {
            padding: 0;
        }

        #creativoChat {
            height: calc(100dvh - 122px);
        }

        #chatPanel {
            height: 100%;
            min-height: 0;
            border-radius: 0;
            border-left: 0;
            border-right: 0;
        }
    }

    /* ============================================
    MOBILE FULLSCREEN CONVERSATION
    ============================================ */

    @media (max-width: 700px) {
        body.chat-room-fullscreen {
            overflow: hidden;
        }

        body.chat-room-fullscreen .topbar,
        body.chat-room-fullscreen .mobile-bottom-nav {
            display: none !important;
        }

        body.chat-room-fullscreen .page-content {
            width: 100%;
            height: 100dvh;
            max-width: none;
            margin: 0;
            padding: 0 !important;
            overflow: hidden;
        }

        body.chat-room-fullscreen #creativoChat {
            position: fixed;
            z-index: 1000;
            inset: 0;
            width: 100vw;
            height: 100dvh;
            margin: 0;
        }

        body.chat-room-fullscreen #chatPanel {
            width: 100%;
            height: 100%;
            min-height: 0;
            border: 0;
            border-radius: 0;
        }

        body.chat-room-fullscreen #chatRoomPane,
        body.chat-room-fullscreen #chatRoomContent {
            width: 100%;
            height: 100%;
            min-height: 0;
        }
    }

    /* Header actions grouped in a single overflow menu. */
    .chat-room-menu-wrap{position:relative;z-index:45}
    .chat-room-menu-trigger{display:grid;width:39px;height:39px;place-items:center;border:1px solid var(--border);border-radius:12px;background:var(--bg-raised);color:var(--text-secondary);cursor:pointer}
    .chat-room-menu-trigger:hover,.chat-room-menu-wrap[aria-expanded="true"] .chat-room-menu-trigger{background:var(--bg-hover,var(--bg-raised));color:var(--text-primary)}
    .chat-room-menu-trigger svg{width:19px;height:19px}
    .chat-room-menu{position:absolute;top:calc(100% + 8px);right:0;display:none;min-width:195px;padding:6px;border:1px solid var(--border-strong);border-radius:13px;background:var(--bg-surface);box-shadow:0 16px 42px #0009}
    .chat-room-menu-wrap.is-open .chat-room-menu{display:grid;gap:3px}
    .chat-room-menu button{display:flex;align-items:center;gap:10px;min-height:39px;padding:0 10px;border:0;border-radius:9px;background:transparent;color:var(--text-primary);font:inherit;font-size:12px;font-weight:700;text-align:left;cursor:pointer}
    .chat-room-menu button:hover{background:var(--bg-raised)}
    .chat-room-menu button.is-danger{color:#ff898b}
    .chat-room-menu button.is-blocked{color:#f0b232}
    .chat-room-menu button svg{width:16px;height:16px;flex:0 0 auto}
    .chat-room-profile-link{display:flex;align-items:center;gap:10px;min-width:0;color:inherit;text-decoration:none}
    .chat-room-profile-link:hover .chat-room-person-name{text-decoration:underline}
    .chat-room-profile-link .chat-room-person-copy{min-width:0}
    .chat-room-person-top .chat-room-person-name a{color:inherit;text-decoration:none}
    .chat-message-row .chat-message-action-wrap{opacity:0;pointer-events:none;transition:opacity .14s ease}
    .chat-message-row:hover .chat-message-action-wrap,
    .chat-message-row:focus-within .chat-message-action-wrap,
    .chat-message-row.is-actions-visible .chat-message-action-wrap{opacity:1;pointer-events:auto}
    .chat-message-action-menu{min-width:190px}
    .chat-message-action-item{min-height:36px;font-size:11px}
    .chat-message-action-item.is-danger{color:#ff8588}
    .chat-message-action-item.is-danger:hover{background:rgba(242,63,66,.12)}
    .chat-delete-confirm-backdrop{position:fixed;inset:0;z-index:12040;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.72);backdrop-filter:blur(8px)}
    .chat-delete-confirm-dialog{width:min(100%,420px);padding:22px;border:1px solid var(--border-strong);border-radius:18px;background:var(--bg-surface);box-shadow:0 28px 80px #000a}
    .chat-delete-confirm-dialog h2{margin:0 0 8px;color:var(--text-primary);font-size:17px;font-weight:850}
    .chat-delete-confirm-dialog p{margin:0;color:var(--text-secondary);font-size:12px;line-height:1.65}
    .chat-delete-confirm-actions{display:flex;flex-direction:column;gap:8px;margin-top:20px}
    .chat-delete-confirm-actions button{min-height:43px;padding:0 14px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-primary);font:inherit;font-size:12px;font-weight:800;cursor:pointer}
    .chat-delete-confirm-actions button.is-danger{border-color:transparent;background:#d83e45;color:#fff}
    .chat-delete-confirm-actions button.is-cancel{background:transparent;color:var(--text-secondary)}
    @media(max-width:900px){
        .chat-room-menu-trigger{width:36px;height:36px}
        .chat-room-menu{min-width:180px}
    }
    @media(max-width:700px){
        .chat-message-row .chat-message-action-wrap{opacity:1;pointer-events:auto}
        .chat-message-action-trigger{width:30px;height:28px}
        .chat-delete-confirm-backdrop{align-items:center;padding:16px}
    }

</style>
@endpush

@section('content')
<div
    class="chat-page"
    id="creativoChat"
    data-current-user-id="{{ auth()->id() }}"
    data-account-type="{{ auth()->user()->account_type ?? 'normal' }}"
    data-list-url="{{ route('chat.conversations') }}"
    data-start-url="{{ route('chat.start') }}"
    data-messages-url-template="{{ route('chat.messages', ['conversation' => '__CONVERSATION_ID__']) }}"
    data-send-url-template="{{ route('chat.messages.send', ['conversation' => '__CONVERSATION_ID__']) }}"
    data-delete-url-template="{{ route('chat.conversations.destroy', ['conversation' => '__CONVERSATION_ID__']) }}"
    data-update-message-url-template="{{ route('chat.messages.update', ['conversation' => '__CONVERSATION_ID__', 'message' => '__MESSAGE_ID__']) }}"
    data-delete-message-url-template="{{ route('chat.messages.destroy', ['conversation' => '__CONVERSATION_ID__', 'message' => '__MESSAGE_ID__']) }}"
    data-hide-message-url-template="{{ route('chat.messages.hide', ['conversation' => '__CONVERSATION_ID__', 'message' => '__MESSAGE_ID__']) }}"
    data-report-message-url-template="{{ route('chat.messages.report', ['conversation' => '__CONVERSATION_ID__', 'message' => '__MESSAGE_ID__']) }}"
    data-block-url-template="{{ route('chat.users.block', ['targetUser' => '__USER_ID__']) }}"
    data-unblock-url-template="{{ route('chat.users.unblock', ['targetUser' => '__USER_ID__']) }}"
    data-report-url-template="{{ route('chat.conversations.report', ['conversation' => '__CONVERSATION_ID__']) }}"
    data-profile-url-template="{{ route('freelancer.public-profile', ['handle' => '__HANDLE__']) }}"
    data-csrf-token="{{ csrf_token() }}"
    data-initial-conversation="{{ request()->query('conversation', '') }}"
>
    <div class="chat-panel" id="chatPanel">
        <aside class="chat-list-pane" id="chatListPane">
            <div class="chat-search-wrap">
                <svg class="chat-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                <input
                    class="chat-search-input"
                    id="chatSearch"
                    type="search"
                    placeholder="Cari percakapan..."
                    aria-label="Cari percakapan"
                    autocomplete="off"
                >
            </div>
            <div class="chat-conversation-list" id="chatConversationList">
                <div class="chat-loading-state">Memuat daftar percakapan...</div>
            </div>
        </aside>

        <section class="chat-room-pane is-mobile-hidden" id="chatRoomPane">
            <div class="chat-room-empty" id="chatRoomPlaceholder">
                <div class="chat-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"></path></svg>
                </div>
                <h2 class="chat-empty-title">Pilih percakapan</h2>
                <p class="chat-empty-description">Pilih percakapan di sebelah kiri untuk mulai membaca pesan.</p>
            </div>

            <div class="chat-room-content chat-hidden" id="chatRoomContent">
                <header class="chat-room-header" id="chatRoomHeader"></header>
                <div class="chat-pinned-commissions chat-hidden" id="chatPinnedCommissions"></div>
                <div class="chat-messages" id="chatMessages" aria-live="polite"></div>
                <div id="chatComposerArea"></div>
            </div>
        </section>
    </div>
</div>

<div class="chat-toast chat-hidden" id="chatToast" role="status" aria-live="polite"></div>

<div class="chat-modal-backdrop chat-hidden" id="chatReportModal" role="dialog" aria-modal="true" aria-labelledby="chatReportTitle">
    <form class="chat-report-modal" id="chatReportForm">
        <div class="chat-report-heading">
            <h2 id="chatReportTitle">Laporkan Percakapan</h2>
            <button class="chat-report-close" type="button" id="chatReportClose" aria-label="Tutup">
                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m18 6-12 12M6 6l12 12"></path></svg>
            </button>
        </div>
        <textarea class="chat-report-textarea" id="chatReportReason" required minlength="5" maxlength="2000" placeholder="Jelaskan kendala atau pelanggaran dalam chat ini..."></textarea>
        <div class="chat-report-actions">
            <button class="chat-report-button" type="button" id="chatReportCancel">Batal</button>
            <button class="chat-report-button is-submit" type="submit" id="chatReportSubmit">Kirim Laporan</button>
        </div>
    </form>
</div>

<div class="chat-delete-confirm-backdrop chat-hidden" id="chatDeleteMessageModal" role="dialog" aria-modal="true" aria-labelledby="chatDeleteMessageTitle">
    <div class="chat-delete-confirm-dialog">
        <h2 id="chatDeleteMessageTitle">Hapus pesan?</h2>
        <p>Pilih apakah pesan ini hanya disembunyikan dari akunmu atau dihapus untuk semua peserta percakapan.</p>
        <div class="chat-delete-confirm-actions">
            <button type="button" id="chatDeleteForMe">Hapus untuk diri sendiri</button>
            <button type="button" class="is-danger" id="chatDeleteForEveryone">Hapus untuk semua orang</button>
            <button type="button" class="is-cancel" id="chatDeleteMessageCancel">Batal</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const root = document.getElementById('creativoChat');
    if (!root) return;

    const urls = {
        list: root.dataset.listUrl,
        start: root.dataset.startUrl,
        messages: root.dataset.messagesUrlTemplate,
        send: root.dataset.sendUrlTemplate,
        destroy: root.dataset.deleteUrlTemplate,
        updateMessage: root.dataset.updateMessageUrlTemplate,
        destroyMessage: root.dataset.deleteMessageUrlTemplate,
        hideMessage: root.dataset.hideMessageUrlTemplate,
        reportMessage: root.dataset.reportMessageUrlTemplate,
        block: root.dataset.blockUrlTemplate,
        unblock: root.dataset.unblockUrlTemplate,
        report: root.dataset.reportUrlTemplate,
        profile: root.dataset.profileUrlTemplate,
    };

    const currentUserId = String(root.dataset.currentUserId || '');
    const accountType = root.dataset.accountType || 'normal';
    const csrfToken = root.dataset.csrfToken || '';

    const elements = {
        list: document.getElementById('chatConversationList'),
        listPane: document.getElementById('chatListPane'),
        roomPane: document.getElementById('chatRoomPane'),
        placeholder: document.getElementById('chatRoomPlaceholder'),
        roomContent: document.getElementById('chatRoomContent'),
        roomHeader: document.getElementById('chatRoomHeader'),
        messages: document.getElementById('chatMessages'),
        composer: document.getElementById('chatComposerArea'),
        search: document.getElementById('chatSearch'),
        toast: document.getElementById('chatToast'),
        reportModal: document.getElementById('chatReportModal'),
        reportForm: document.getElementById('chatReportForm'),
        reportReason: document.getElementById('chatReportReason'),
        reportSubmit: document.getElementById('chatReportSubmit'),
    };

    const state = {
        conversations: [],
        activeConversationId: null,
        activeConversation: null,
        messages: [],
        searchTerm: '',
        selectedFile: null,
        previewUrl: null,
        loadingMessages: false,
        sending: false,
        editingMessageId: null,
        actionMenuMessageId: null,
        actionVisibleMessageId: null,
        pendingDeleteMessageId: null,
        reportMessageId: null,
    };

    let toastTimeout = null;

    // ============================================
    // REAL-TIME CHAT: ECHO SUBSCRIPTION
    // ============================================

    let subscribedConversationId = null;

    // Vite module scripts may finish loading after this inline script.
    // Wait for Echo to be available before subscribing.
    const echoReady = new Promise((resolve) => {
        if (window.Echo) {
            resolve(window.Echo);
            return;
        }

        window.addEventListener('load', () => {
            resolve(window.Echo || null);
        }, { once: true });
    });

    function leaveConversationChannel() {
        if (window.Echo && subscribedConversationId) {
            window.Echo.leave(
                `conversation.${subscribedConversationId}`
            );
        }

        subscribedConversationId = null;
    }

    function subscribeToConversationChannel(conversationId) {
        const id = String(conversationId);

        echoReady.then((echo) => {
            if (!echo) {
                console.error('[Creativo Chat] Laravel Echo belum tersedia.');
                return;
            }

            // Prevent outdated asynchronous subscriptions.
            if (String(state.activeConversationId) !== id) return;

            // Already subscribed to this conversation.
            if (subscribedConversationId === id) return;

            // Leave the previous conversation.
            if (subscribedConversationId) {
                echo.leave(`conversation.${subscribedConversationId}`);
            }

            subscribedConversationId = id;

            console.info(`[Creativo Chat] Subscribing to conversation.${id}`);

            const channel = echo.private(`conversation.${id}`);

            channel.subscribed(() => {
                console.info(`[Creativo Chat] Listening to conversation.${id}`);
            });

            channel.error((error) => {
                console.error('[Creativo Chat] Channel subscription error:', error);
            });

            channel.listen('.chat.message.sent', async (event) => {
                if (String(event.conversationId) !== id) return;

                // The sender already receives the saved message
                // through the normal POST response.
                if (String(event.senderId) === currentUserId) return;

                console.info('[Creativo Chat] Incoming message:', event.messageId);

                try {
                    // Refresh the open conversation immediately.
                    if (
                        String(state.activeConversationId) === id &&
                        !document.hidden
                    ) {
                        const url = replaceRouteToken(
                            urls.messages,
                            '__CONVERSATION_ID__',
                            id
                        );

                        const payload = await requestJson(url);

                        if (String(state.activeConversationId) !== id) return;

                        state.activeConversation = payload.conversation;

                        const incomingMessages = Array.isArray(payload.messages)
                            ? payload.messages
                            : state.messages;

                        const messagesChanged =
                            JSON.stringify(incomingMessages) !==
                            JSON.stringify(state.messages);

                        state.messages = incomingMessages;

                        state.conversations = state.conversations.map((item) =>
                            String(item.id) === id
                                ? { ...payload.conversation, unreadCount: 0 }
                                : item
                        );

                        renderConversationList();

                        if (messagesChanged) {
                            renderMessages({ preserveScroll: true });
                        }
                    } else {
                        // Refresh unread count when another conversation
                        // is open or this browser tab is in the background.
                        const payload = await requestJson(urls.list);

                        state.conversations = Array.isArray(payload.conversations)
                            ? payload.conversations
                            : state.conversations;

                        renderConversationList();
                    }
                } catch (error) {
                    console.error(
                        '[Creativo Chat] Failed to refresh incoming message:',
                        error
                    );
                }
            });
        });
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[character]);
    }

    function initials(name) {
        const parts = String(name || 'Pengguna').trim().split(/\s+/).filter(Boolean);
        return parts.slice(0, 2).map((part) => part.charAt(0).toUpperCase()).join('') || 'P';
    }

    function avatarMarkup(url, name, small = false) {
        const sizeClass = small ? ' chat-avatar-small' : '';
        const fallback = `<span class="chat-avatar${sizeClass}">${escapeHtml(initials(name))}</span>`;
        if (!url) return fallback;
        return `<span class="chat-avatar${sizeClass}"><img src="${escapeHtml(url)}" alt="${escapeHtml(name)}"></span>`;
    }

    function attachAvatarFallbacks(scope) {
        scope.querySelectorAll('.chat-avatar img').forEach((image) => {
            image.addEventListener('error', () => {
                const wrapper = image.closest('.chat-avatar');
                if (wrapper) wrapper.textContent = initials(image.alt);
            }, { once: true });
        });
    }

    function relativeTime(value) {
        if (!value) return '';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        const seconds = Math.round((date.getTime() - Date.now()) / 1000);
        const absolute = Math.abs(seconds);
        const formatter = new Intl.RelativeTimeFormat('id-ID', { numeric: 'auto' });
        if (absolute < 60) return 'Baru saja';
        if (absolute < 3600) return formatter.format(Math.round(seconds / 60), 'minute');
        if (absolute < 86400) return formatter.format(Math.round(seconds / 3600), 'hour');
        if (absolute < 604800) return formatter.format(Math.round(seconds / 86400), 'day');
        return new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short' }).format(date);
    }

    async function requestJson(url, options = {}) {
        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            ...(options.headers || {}),
        };
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers,
        });
        let payload = {};
        try {
            payload = await response.json();
        } catch (error) {
            payload = {};
        }
        if (!response.ok) {
            const validationMessage = payload.errors
                ? Object.values(payload.errors).flat().join(' ')
                : '';
            throw new Error(validationMessage || payload.message || `Permintaan gagal (${response.status}).`);
        }
        return payload;
    }

    function replaceRouteToken(template, token, value) {
        return template.replace(token, encodeURIComponent(String(value)));
    }

    function showToast(message, type = 'success') {
        elements.toast.textContent = message;
        elements.toast.classList.toggle('is-error', type === 'error');
        elements.toast.classList.remove('chat-hidden');
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => elements.toast.classList.add('chat-hidden'), 3600);
    }

    function isMobile() {
        return window.matchMedia('(max-width: 700px)').matches;
    }

    function syncMobilePanes() {
        const mobile = isMobile();
        const conversationOpen = Boolean(state.activeConversationId);

        // Fullscreen hanya aktif pada mobile ketika room dibuka.
        document.body.classList.toggle(
            'chat-room-fullscreen',
            mobile && conversationOpen
        );

        if (mobile) {
            elements.listPane.classList.toggle(
                'is-mobile-hidden',
                conversationOpen
            );

            elements.roomPane.classList.toggle(
                'is-mobile-hidden',
                !conversationOpen
            );
        } else {
            elements.listPane.classList.remove('is-mobile-hidden');
            elements.roomPane.classList.remove('is-mobile-hidden');
        }
    }

    function renderConversationList() {
        const needle = state.searchTerm.trim().toLocaleLowerCase('id-ID');
        const filtered = state.conversations.filter((conversation) => {
            if (!needle) return true;
            return [conversation.peerName, conversation.peerHandle, conversation.lastMessageText]
                .some((value) => String(value || '').toLocaleLowerCase('id-ID').includes(needle));
        });

        if (!state.conversations.length) {
            const description = accountType === 'freelancer'
                ? 'Percakapan dengan klien yang menghubungi atau memesan jasamu akan muncul di sini.'
                : 'Buka profil freelancer mana saja lalu tekan tombol Chat untuk memulai diskusi.';
            elements.list.innerHTML = `
                <div class="chat-list-empty">
                    <div class="chat-empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg></div>
                    <h2 class="chat-empty-title">Belum ada percakapan</h2>
                    <p class="chat-empty-description">${escapeHtml(description)}</p>
                </div>`;
            return;
        }

        if (!filtered.length) {
            elements.list.innerHTML = '<div class="chat-list-empty"><p class="chat-empty-title">Tidak ada hasil</p><p class="chat-empty-description">Coba kata kunci lain.</p></div>';
            return;
        }

        elements.list.innerHTML = filtered.map((conversation) => {
            const active = String(conversation.id) === String(state.activeConversationId);
            const unread = Number(conversation.unreadCount || 0);
            return `
                <button type="button" class="chat-conversation-item${active ? ' is-active' : ''}${unread > 0 ? ' is-unread' : ''}" data-conversation-id="${escapeHtml(conversation.id)}">
                    ${avatarMarkup(conversation.peerAvatarUrl, conversation.peerName)}
                    <span class="chat-conversation-copy">
                        <span class="chat-conversation-top">
                            <span class="chat-conversation-name">${escapeHtml(conversation.peerName)}</span>
                            <span class="chat-conversation-time">${escapeHtml(relativeTime(conversation.lastMessageAt))}</span>
                        </span>
                        <span class="chat-conversation-handle">@${escapeHtml(conversation.peerHandle || 'pengguna')}</span>
                        <span class="chat-conversation-bottom">
                            <span class="chat-conversation-preview">${escapeHtml(conversation.lastMessageText || 'Mulai percakapan')}</span>
                            ${unread > 0 ? `<span class="chat-unread-count">${unread > 99 ? '99+' : unread}</span>` : ''}
                        </span>
                    </span>
                </button>`;
        }).join('');

        attachAvatarFallbacks(elements.list);
    }

    function renderRoomHeader() {
        const conversation = state.activeConversation;
        if (!conversation) {
            elements.roomHeader.innerHTML = '';
            return;
        }

        const blockedByMe = Boolean(conversation.isBlockedByMe);
        const hasProfile = Boolean(conversation.peerFreelancerId && conversation.peerHandle);
        const profileUrl = hasProfile
            ? replaceRouteToken(urls.profile, '__HANDLE__', conversation.peerHandle)
            : '';

        const identityMarkup = hasProfile
            ? `<a class="chat-room-profile-link" href="${escapeHtml(profileUrl)}">
                    ${avatarMarkup(conversation.peerAvatarUrl, conversation.peerName, true)}
                    <div class="chat-room-person-copy">
                        <div class="chat-room-person-top">
                            <h2 class="chat-room-person-name">${escapeHtml(conversation.peerName)}</h2>
                        </div>
                        <p class="chat-room-person-meta">@${escapeHtml(conversation.peerHandle || 'pengguna')} · ${conversation.peerAccountType === 'freelancer' ? 'Freelancer' : 'Akun Normal'}</p>
                    </div>
                </a>`
            : `${avatarMarkup(conversation.peerAvatarUrl, conversation.peerName, true)}
                <div class="chat-room-person-copy">
                    <div class="chat-room-person-top">
                        <h2 class="chat-room-person-name">${escapeHtml(conversation.peerName)}</h2>
                    </div>
                    <p class="chat-room-person-meta">@${escapeHtml(conversation.peerHandle || 'pengguna')} · ${conversation.peerAccountType === 'freelancer' ? 'Freelancer' : 'Akun Normal'}</p>
                </div>`;

        elements.roomHeader.innerHTML = `
            <div class="chat-room-person">
                <button type="button" class="chat-back-button" id="chatBackButton" aria-label="Kembali ke daftar chat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                ${identityMarkup}
            </div>
            <div class="chat-room-actions">
                <div class="chat-room-menu-wrap" id="chatRoomMenuWrap">
                    <button type="button" class="chat-room-menu-trigger" id="chatRoomMenuTrigger" aria-label="Menu percakapan" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                    </button>
                    <div class="chat-room-menu" role="menu">
                        <button type="button" id="chatDeleteButton" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m4 4v6m6-6v6"/></svg>
                            Hapus chat dari daftar
                        </button>
                        <button type="button" id="chatBlockButton" class="${blockedByMe ? 'is-blocked' : ''}" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/></svg>
                            ${blockedByMe ? 'Buka blokir' : 'Blokir pengguna'}
                        </button>
                        <button type="button" id="chatReportButton" class="is-danger" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V5m0 0c5-4 10 4 16 0v11c-6 4-11-4-16 0"/></svg>
                            Laporkan percakapan
                        </button>
                    </div>
                </div>
            </div>`;

        document.getElementById('chatBackButton')?.addEventListener('click', () => {
            leaveConversationChannel();
            state.activeConversationId = null;
            state.activeConversation = null;
            state.messages = [];
            renderConversationList();
            renderRoom();
            syncMobilePanes();
        });
        document.getElementById('chatDeleteButton')?.addEventListener('click', () => {
            closeRoomMenu();
            deleteConversation();
        });
        document.getElementById('chatBlockButton')?.addEventListener('click', () => {
            closeRoomMenu();
            toggleBlock();
        });
        document.getElementById('chatReportButton')?.addEventListener('click', () => {
            closeRoomMenu();
            openReportModal();
        });

        const roomMenu = document.getElementById('chatRoomMenuWrap');
        const roomMenuTrigger = document.getElementById('chatRoomMenuTrigger');
        roomMenuTrigger?.addEventListener('click', () => {
            const open = roomMenu?.classList.toggle('is-open') || false;
            roomMenuTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        attachAvatarFallbacks(elements.roomHeader);
    }

    function closeRoomMenu() {
        const menu = document.getElementById('chatRoomMenuWrap');
        const trigger = document.getElementById('chatRoomMenuTrigger');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
    }

    function localDateKey(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        return `${date.getFullYear()}-${date.getMonth() + 1}-${date.getDate()}`;
    }

    function dateDividerLabel(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';

        const today = new Date();
        const yesterday = new Date();
        yesterday.setDate(today.getDate() - 1);

        if (localDateKey(date) === localDateKey(today)) return 'Hari ini';
        if (localDateKey(date) === localDateKey(yesterday)) return 'Kemarin';

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(date);
    }

    function messageClock(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return '';
        return new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
        }).format(date);
    }

    function receiptMarkup(message) {
        if (message.pending) {
            return `<span class="chat-message-receipt is-pending" title="Mengirim" aria-label="Mengirim">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="8" cy="8" r="6.1"/><path d="M8 4.5V8l2.3 1.4"/></svg>
            </span>`;
        }

        if (message.readAt) {
            return `<span class="chat-message-receipt is-read" title="Dibaca" aria-label="Dibaca">
                <svg viewBox="0 0 20 13" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m1.5 6.5 3.2 3.2 6-6"/><path d="m8 6.5 3.2 3.2 7-7"/></svg>
            </span>`;
        }

        if (message.deliveredAt) {
            return `<span class="chat-message-receipt is-delivered" title="Terkirim ke penerima" aria-label="Terkirim ke penerima">
                <svg viewBox="0 0 20 13" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m1.5 6.5 3.2 3.2 6-6"/><path d="m8 6.5 3.2 3.2 7-7"/></svg>
            </span>`;
        }

        return `<span class="chat-message-receipt" title="Terkirim" aria-label="Terkirim">
            <svg viewBox="0 0 16 13" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m2 6.5 3.2 3.2 8-8"/></svg>
        </span>`;
    }

    function formatFileSize(bytes) {
        const size = Number(bytes || 0);
        if (!size) return 'Ukuran tidak diketahui';
        if (size < 1024) return `${size} B`;
        if (size < 1024 * 1024) return `${(size / 1024).toFixed(1)} KB`;
        if (size < 1024 * 1024 * 1024) return `${(size / (1024 * 1024)).toFixed(1)} MB`;
        return `${(size / (1024 * 1024 * 1024)).toFixed(2)} GB`;
    }

    function attachmentMarkup(message) {
        const url = message.attachmentUrl || message.localPreviewUrl || '';
        if (!url) return '';

        const category = message.attachmentCategory || 'file';
        const name = escapeHtml(message.attachmentName || 'Lampiran');
        const mime = escapeHtml(message.attachmentMime || 'application/octet-stream');
        const size = escapeHtml(formatFileSize(message.attachmentSize));
        const downloadUrl = message.attachmentDownloadUrl || '';
        const ext = String(message.attachmentName || '').split('.').pop().toUpperCase().slice(0, 5);
        const download = downloadUrl
            ? `<a class="chat-attachment-download" href="${escapeHtml(downloadUrl)}" aria-label="Unduh ${name}" title="Unduh file"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/></svg></a>`
            : '';

        if (category === 'image') {
            return `<div class="chat-attachment-media-wrap"><a href="${escapeHtml(url)}" target="_blank" rel="noopener"><img class="chat-message-attachment" src="${escapeHtml(url)}" alt="${name}" loading="lazy"></a><div class="chat-attachment-media-tools">${download}</div></div>`;
        }
        if (category === 'video') {
            return `<div class="chat-attachment-media-wrap"><video class="chat-message-video" controls preload="metadata"><source src="${escapeHtml(url)}" type="${mime}">Browser tidak mendukung pemutaran video.</video><div class="chat-attachment-media-tools">${download}</div></div>`;
        }
        if (category === 'audio') {
            return `<div class="chat-attachment-media-wrap"><audio class="chat-message-audio" controls preload="none"><source src="${escapeHtml(url)}" type="${mime}">Browser tidak mendukung pemutaran audio.</audio><div class="chat-attachment-media-tools">${download}</div></div>`;
        }

        const openPreview = category === 'pdf' || category === 'text';
        const href = openPreview ? url : (downloadUrl || url);
        const target = openPreview ? ' target="_blank" rel="noopener"' : '';
        const label = category === 'pdf' ? 'PDF · Buka pratinjau' : category === 'text' ? 'Dokumen teks · Buka' : 'File · Unduh';

        const previewAction = openPreview
            ? `<a class="chat-attachment-download" href="${escapeHtml(href)}"${target} aria-label="Buka ${name}" title="Buka pratinjau"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3h7v7M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg></a>`
            : '';

        return `<div class="chat-attachment-filecard">
            <span class="chat-attachment-fileicon">${escapeHtml(ext || 'FILE')}</span>
            <span class="chat-attachment-filecopy"><span class="chat-attachment-filename">${name}</span><span class="chat-attachment-filesize">${escapeHtml(label)} · ${size}</span></span>
            <span class="chat-attachment-file-actions">${previewAction}${download}</span>
        </div>`;
    }

    function messageActionMarkup(message) {
        const mine = String(message.senderId) === currentUserId;
        if (message.pending || message.isDeleted || state.editingMessageId === String(message.id)) return '';

        const id = escapeHtml(message.id);
        const open = state.actionMenuMessageId === String(message.id);
        const copyButton = `<button type="button" class="chat-message-action-item" data-message-action="copy" data-message-id="${id}" role="menuitem">Salin</button>`;
        const menuItems = mine
            ? `${copyButton}
               <button type="button" class="chat-message-action-item" data-message-action="edit" data-message-id="${id}" role="menuitem">Edit pesan</button>
               <button type="button" class="chat-message-action-item is-danger" data-message-action="delete" data-message-id="${id}" role="menuitem">Hapus</button>`
            : `${copyButton}
               <button type="button" class="chat-message-action-item" data-message-action="hide" data-message-id="${id}" role="menuitem">Hapus untuk diri sendiri</button>
               <button type="button" class="chat-message-action-item is-danger" data-message-action="report" data-message-id="${id}" role="menuitem">Laporkan pesan</button>`;

        return `<div class="chat-message-action-wrap${open ? ' is-open' : ''}">
            <button type="button" class="chat-message-action-trigger" data-message-action-toggle="${id}" aria-label="Aksi pesan" aria-expanded="${open ? 'true' : 'false'}" title="Aksi pesan">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
            </button>
            <div class="chat-message-action-menu" role="menu">${menuItems}</div>
        </div>`;
    }

    function renderMessages({ preserveScroll = false } = {}) {
        const previousScrollTop = elements.messages.scrollTop;
        const wasNearBottom = elements.messages.scrollHeight - elements.messages.clientHeight - elements.messages.scrollTop < 90;

        if (state.loadingMessages) {
            elements.messages.innerHTML = '<div class="chat-loading-state">Memuat pesan...</div>';
            return;
        }
        if (!state.messages.length) {
            const peerName = state.activeConversation?.peerName || 'pengguna ini';
            elements.messages.innerHTML = `
                <div class="chat-room-empty" style="min-height:220px">
                    <h2 class="chat-empty-title">Mulai percakapan dengan ${escapeHtml(peerName)}</h2>
                    <p class="chat-empty-description">Tanyakan ketersediaan slot, revisi, atau detail brief komisi di sini.</p>
                </div>`;
            return;
        }

        let previousDateKey = '';
        const markup = [];

        state.messages.forEach((message) => {
            const dateKey = localDateKey(message.createdAt);
            if (dateKey && dateKey !== previousDateKey) {
                markup.push(`<div class="chat-date-divider"><span>${escapeHtml(dateDividerLabel(message.createdAt))}</span></div>`);
                previousDateKey = dateKey;
            }

            const mine = String(message.senderId) === currentUserId;
            const isDeleted = Boolean(message.isDeleted);
            const isEditing = state.editingMessageId === String(message.id);
            const bubbleClasses = `chat-message-bubble${!isDeleted ? ' has-actions' : ''}`;
            let bodyMarkup = '';

            if (isEditing) {
                bodyMarkup = `<form class="chat-message-edit-form" data-edit-message-form="${escapeHtml(message.id)}">
                    <textarea class="chat-message-edit-input" name="body" maxlength="5000" required>${escapeHtml(message.body || '')}</textarea>
                    <div class="chat-message-edit-actions"><button type="button" data-message-edit-cancel>Batal</button><button type="submit">Simpan</button></div>
                </form>`;
            } else if (isDeleted) {
                bodyMarkup = '<p class="chat-message-body is-deleted">Pesan ini telah dihapus</p>';
            } else if (message.body) {
                bodyMarkup = `<p class="chat-message-body">${escapeHtml(message.body)}</p>`;
            }

            const editedMarkup = message.editedAt && !isDeleted
                ? '<span class="chat-message-edited">diedit</span>'
                : '';

            markup.push(`
                <div class="chat-message-row${mine ? ' is-mine' : ''}${state.actionVisibleMessageId === String(message.id) ? ' is-actions-visible' : ''}" data-message-row="${escapeHtml(message.id)}">
                    ${!mine ? avatarMarkup(message.senderAvatar, message.senderName, true) : ''}
                    <div class="${bubbleClasses}" data-message-id="${escapeHtml(message.id)}" data-own-message="${mine ? '1' : '0'}">
                        ${messageActionMarkup(message)}
                        ${bodyMarkup}
                        ${!isDeleted ? attachmentMarkup(message) : ''}
                        <div class="chat-message-meta">
                            <span class="chat-message-time">${escapeHtml(messageClock(message.createdAt))}</span>
                            ${editedMarkup}
                            ${mine ? receiptMarkup(message) : ''}
                        </div>
                    </div>
                </div>`);
        });

        elements.messages.innerHTML = markup.join('');
        attachAvatarFallbacks(elements.messages);

        if (!preserveScroll || wasNearBottom) {
            elements.messages.scrollTop = elements.messages.scrollHeight;
        } else {
            elements.messages.scrollTop = previousScrollTop;
        }
    }

    function renderComposer() {
        const conversation = state.activeConversation;
        if (!conversation) {
            elements.composer.innerHTML = '';
            return;
        }

        if (conversation.isBlockedByMe || conversation.isBlockedByPeer) {
            const message = conversation.isBlockedByMe
                ? 'Kamu memblokir pengguna ini. Buka blokir untuk mengirim pesan lagi.'
                : 'Kamu tidak dapat mengirim pesan ke percakapan ini.';
            elements.composer.innerHTML = `
                <div class="chat-blocked-banner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                    <span>${escapeHtml(message)}</span>
                </div>`;
            return;
        }

        elements.composer.innerHTML = `
            <form class="chat-composer-wrap" id="chatSendForm">
                <div class="chat-attachment-preview chat-hidden" id="chatAttachmentPreview"></div>
                <div class="chat-composer-row">
                    <label class="chat-attach-button" title="Lampirkan media atau dokumen">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m21.4 11.1-8.5 8.5a5.5 5.5 0 0 1-7.8-7.8l9.2-9.2a3.7 3.7 0 0 1 5.2 5.2l-9.2 9.2a1.9 1.9 0 0 1-2.6-2.6l8.5-8.5"/></svg>
                        <input type="file" id="chatAttachmentInput" accept=".jpg,.jpeg,.png,.webp,.gif,.avif,.tif,.tiff,.heic,.mp4,.mov,.webm,.m4v,.mkv,.mp3,.wav,.ogg,.m4a,.aac,.flac,.opus,.mid,.midi,.pdf,.doc,.docx,.txt,.md,.markdown,.lrc,.fountain,.rtf,.odt,.xls,.xlsx,.csv,.ppt,.pptx,.srt,.ass,.ssa,.vtt,.xml,.musicxml,.mxl,.mscx,.mscz,.gp,.gpx,.sib,.musx,.psd,.ai,.blend,.ase,.aseprite,.aep,.prproj,.aup3,.flp,.als,.logicx,.band,.drp,.kdenlive,.mlt,.fcpxml,.fdx,.indd,.idml,.xcf,.kra,.afdesign,.afphoto,.otf,.ttf,.woff,.woff2,.stl,.c4d,.fbx,.obj,.gltf,.glb,.zip,.7z,.rar" hidden>
                    </label>
                    <input class="chat-message-input" id="chatMessageInput" type="text" maxlength="5000" placeholder="Tulis pesan atau kirim file..." autocomplete="off">
                    <button class="chat-send-button" id="chatSendButton" type="submit" aria-label="Kirim pesan" disabled>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </button>
                </div>
            </form>`;

        const input = document.getElementById('chatMessageInput');
        const fileInput = document.getElementById('chatAttachmentInput');
        input?.addEventListener('input', updateSendButton);
        fileInput?.addEventListener('change', handleFileSelect);
        document.getElementById('chatSendForm')?.addEventListener('submit', sendMessage);
        updateSendButton();
    }

    function updateSendButton() {
        const button = document.getElementById('chatSendButton');
        const input = document.getElementById('chatMessageInput');
        if (!button || !input) return;
        button.disabled = state.sending || (!input.value.trim() && !state.selectedFile);
    }

    function renderRoom() {
        const active = Boolean(state.activeConversation);
        elements.placeholder.classList.toggle('chat-hidden', active);
        elements.roomContent.classList.toggle('chat-hidden', !active);
        if (!active) {
            elements.roomHeader.innerHTML = '';
            elements.messages.innerHTML = '';
            elements.composer.innerHTML = '';
            return;
        }
        renderRoomHeader();
        renderMessages();
        renderComposer();
    }

    async function loadConversations({ selectDefault = true } = {}) {
        elements.list.innerHTML = '<div class="chat-loading-state">Memuat daftar percakapan...</div>';
        try {
            const payload = await requestJson(urls.list);
            state.conversations = Array.isArray(payload.conversations) ? payload.conversations : [];
            renderConversationList();

            if (state.activeConversationId) {
                const refreshed = state.conversations.find((item) => String(item.id) === String(state.activeConversationId));
                if (refreshed) state.activeConversation = refreshed;
            }

            if (selectDefault && !state.activeConversationId) {
                const initialId = root.dataset.initialConversation;
                const requested = initialId
                    ? state.conversations.find((item) => String(item.id) === String(initialId))
                    : null;
                const firstDesktop = !isMobile() ? state.conversations[0] : null;
                const target = requested || firstDesktop;
                if (target) await openConversation(target.id);
                else syncMobilePanes();
            } else {
                renderRoom();
                syncMobilePanes();
            }
        } catch (error) {
            elements.list.innerHTML = `
                <div class="chat-error-state">
                    <h2 class="chat-empty-title">Gagal memuat percakapan</h2>
                    <p class="chat-empty-description">${escapeHtml(error.message)}</p>
                    <button type="button" class="chat-primary-retry" id="chatRetryList">Coba Lagi</button>
                </div>`;
            document.getElementById('chatRetryList')?.addEventListener('click', () => loadConversations());
        }
    }

    async function openConversation(conversationId) {
        state.activeConversationId = String(conversationId);
        state.activeConversation = state.conversations.find((item) => String(item.id) === String(conversationId)) || null;
        state.messages = [];
        state.loadingMessages = true;
        renderConversationList();
        renderRoom();
        syncMobilePanes();

        try {
            const url = replaceRouteToken(urls.messages, '__CONVERSATION_ID__', conversationId);
            const payload = await requestJson(url);
            state.activeConversation = payload.conversation;
            state.messages = Array.isArray(payload.messages) ? payload.messages : [];
            state.loadingMessages = false;
            state.conversations = state.conversations.map((item) =>
                String(item.id) === String(conversationId)
                    ? { ...payload.conversation, unreadCount: 0 }
                    : item
            );

            // Subscribe after the conversation has been successfully loaded.
            subscribeToConversationChannel(conversationId);

            renderConversationList();
            renderRoom();
        } catch (error) {
            state.loadingMessages = false;
            renderRoom();
            showToast(error.message || 'Gagal memuat percakapan.', 'error');
        }
    }

    const maxAttachmentBytes = 150 * 1024 * 1024;
    const allowedAttachmentExtensions = new Set([
        'jpg','jpeg','png','webp','gif','avif','tif','tiff','heic','mp4','mov','webm','m4v','mkv',
        'mp3','wav','ogg','m4a','aac','flac','opus','pdf','doc','docx',
        'txt','md','markdown','lrc','fountain','rtf','odt','xls','xlsx','csv','ppt','pptx','srt','ass','ssa','vtt','xml',
        'musicxml','mxl','mscx','mscz','gp','gpx','sib','musx','psd','ai','blend','ase','aseprite','aep','prproj','aup3','flp','als','logicx',
        'band','drp','kdenlive','mlt','fcpxml','fdx','indd','idml','xcf','kra','afdesign','afphoto','otf','ttf','woff','woff2','stl','c4d','fbx','obj','gltf','glb','zip','7z','rar'
    ]);

    function classifyLocalFile(file) {
        const extension = String(file.name || '').split('.').pop().toLowerCase();
        const mime = String(file.type || '').toLowerCase();
        if (['jpg','jpeg','png','webp','gif','avif'].includes(extension)) return 'image';
        if (['mp4','mov','webm','m4v','mkv'].includes(extension)) return 'video';
        if (['mp3','wav','ogg','m4a','aac','flac','opus'].includes(extension)) return 'audio';
        if (extension === 'pdf') return 'pdf';
        if (['txt','md','markdown','lrc','fountain','csv','srt','ass','ssa','vtt'].includes(extension) || mime === 'text/plain') return 'text';
        return 'file';
    }

    function previewSelectedAttachment(file, previewUrl) {
        const category = classifyLocalFile(file);
        const size = formatFileSize(file.size);
        let preview = '';
        if (category === 'image') preview = `<img src="${escapeHtml(previewUrl)}" alt="Pratinjau lampiran">`;
        else if (category === 'video') preview = `<video src="${escapeHtml(previewUrl)}" muted controls></video>`;
        else if (category === 'audio') preview = `<audio src="${escapeHtml(previewUrl)}" controls></audio>`;
        else preview = `<span class="chat-attachment-fileicon">${escapeHtml(file.name.split('.').pop().toUpperCase().slice(0,5) || 'FILE')}</span>`;

        const node = document.getElementById('chatAttachmentPreview');
        if (!node) return;
        node.innerHTML = `${preview}<span class="chat-attachment-preview-copy"><span class="chat-attachment-preview-name">${escapeHtml(file.name)}</span><span class="chat-attachment-preview-meta">${escapeHtml(size)} · Siap dikirim</span></span><button type="button" class="chat-remove-attachment" id="chatRemoveAttachment">Hapus</button>`;
        node.classList.remove('chat-hidden');
        document.getElementById('chatRemoveAttachment')?.addEventListener('click', clearAttachment);
    }

    async function handleFileSelect(event) {
        const file = event.target.files?.[0] || null;
        if (!file) return;
        const extension = String(file.name || '').split('.').pop().toLowerCase();
        if (!allowedAttachmentExtensions.has(extension)) {
            showToast('Format file ini belum didukung Creativo Chat.', 'error');
            event.target.value = '';
            return;
        }
        if (file.size > maxAttachmentBytes) {
            showToast('Ukuran lampiran maksimal 150 MB.', 'error');
            event.target.value = '';
            return;
        }

        state.selectedFile = file;
        if (state.previewUrl) URL.revokeObjectURL(state.previewUrl);
        state.previewUrl = URL.createObjectURL(file);
        previewSelectedAttachment(file, state.previewUrl);
        updateSendButton();
    }

    function clearAttachment() {
        state.selectedFile = null;
        if (state.previewUrl) URL.revokeObjectURL(state.previewUrl);
        state.previewUrl = null;
        const input = document.getElementById('chatAttachmentInput');
        if (input) input.value = '';
        const preview = document.getElementById('chatAttachmentPreview');
        if (preview) {
            preview.innerHTML = '';
            preview.classList.add('chat-hidden');
        }
        updateSendButton();
    }

    async function sendMessage(event) {
        event.preventDefault();
        if (!state.activeConversationId || state.sending) return;
        const input = document.getElementById('chatMessageInput');
        const body = input?.value.trim() || '';
        if (!body && !state.selectedFile) return;

        const conversationId = String(state.activeConversationId);
        const pendingId = `pending-${Date.now()}`;
        const pendingBody = body;
        const pendingAttachment = state.previewUrl;

        state.sending = true;
        state.messages.push({
            id: pendingId,
            senderId: currentUserId,
            senderName: 'Kamu',
            body: pendingBody,
            attachmentUrl: null,
            localPreviewUrl: pendingAttachment,
            attachmentName: state.selectedFile?.name || null,
            attachmentMime: state.selectedFile?.type || 'application/octet-stream',
            attachmentCategory: state.selectedFile ? classifyLocalFile(state.selectedFile) : null,
            attachmentSize: state.selectedFile?.size || 0,
            createdAt: new Date().toISOString(),
            pending: true,
        });
        if (input) input.value = '';
        renderMessages();
        updateSendButton();

        const formData = new FormData();
        if (body) formData.append('body', body);
        if (state.selectedFile) formData.append('attachment', state.selectedFile);

        try {
            const url = replaceRouteToken(urls.send, '__CONVERSATION_ID__', conversationId);
            const payload = await requestJson(url, { method: 'POST', body: formData });
            if (String(state.activeConversationId) !== conversationId) {
                clearAttachment();
                return;
            }

            state.activeConversation = payload.conversation;
            state.messages = Array.isArray(payload.messages) ? payload.messages : state.messages.filter((item) => item.id !== pendingId);
            state.conversations = state.conversations
                .map((item) => String(item.id) === conversationId ? payload.conversation : item)
                .sort((a, b) => new Date(b.lastMessageAt || 0) - new Date(a.lastMessageAt || 0));
            clearAttachment();
            renderConversationList();
            renderRoom();
        } catch (error) {
            if (String(state.activeConversationId) === conversationId) {
                state.messages = state.messages.filter((item) => item.id !== pendingId);
                renderMessages();
                const currentInput = document.getElementById('chatMessageInput');
                if (currentInput && pendingBody) currentInput.value = pendingBody;
                showToast(error.message || 'Gagal mengirim pesan.', 'error');
            }
        } finally {
            state.sending = false;
            updateSendButton();
        }
    }

    async function saveMessageEdit(form) {
        const messageId = form.dataset.editMessageForm;
        const textarea = form.querySelector('textarea[name="body"]');
        const body = textarea?.value.trim() || '';
        if (!messageId || !body) {
            showToast('Pesan tidak boleh kosong.', 'error');
            return;
        }

        const url = replaceRouteToken(
            replaceRouteToken(urls.updateMessage, '__CONVERSATION_ID__', state.activeConversationId),
            '__MESSAGE_ID__',
            messageId
        );

        const submit = form.querySelector('button[type="submit"]');
        if (submit) { submit.disabled = true; submit.textContent = 'Menyimpan...'; }
        try {
            const payload = await requestJson(url, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ body }),
            });
            state.messages = state.messages.map((item) => String(item.id) === String(messageId) ? payload.message : item);
            state.editingMessageId = null;
            state.actionMenuMessageId = null;
            state.actionVisibleMessageId = null;
            renderMessages({ preserveScroll: true });
            showToast('Pesan berhasil diedit.');
        } catch (error) {
            showToast(error.message || 'Pesan gagal diedit.', 'error');
            if (submit) { submit.disabled = false; submit.textContent = 'Simpan'; }
        }
    }

    function openMessageDeleteModal(messageId) {
        const message = state.messages.find((item) => String(item.id) === String(messageId));
        if (!message || String(message.senderId) !== currentUserId || message.isDeleted) return;
        state.pendingDeleteMessageId = String(messageId);
        document.getElementById('chatDeleteMessageModal')?.classList.remove('chat-hidden');
    }

    function closeMessageDeleteModal() {
        document.getElementById('chatDeleteMessageModal')?.classList.add('chat-hidden');
        state.pendingDeleteMessageId = null;
    }

    async function hideMessageForMe(messageId) {
        const conversationId = state.activeConversationId;
        if (!conversationId) return;
        const url = replaceRouteToken(
            replaceRouteToken(urls.hideMessage, '__CONVERSATION_ID__', conversationId),
            '__MESSAGE_ID__',
            messageId
        );
        try {
            await requestJson(url, { method: 'DELETE' });
            state.messages = state.messages.filter((item) => String(item.id) !== String(messageId));
            state.actionMenuMessageId = null;
            state.actionVisibleMessageId = null;
            renderMessages({ preserveScroll: true });
            showToast('Pesan dihapus dari tampilanmu.');
        } catch (error) {
            showToast(error.message || 'Pesan gagal disembunyikan.', 'error');
        }
    }

    async function deleteSingleMessage(messageId) {
        const message = state.messages.find((item) => String(item.id) === String(messageId));
        if (!message || String(message.senderId) !== currentUserId || message.isDeleted) return;

        const url = replaceRouteToken(
            replaceRouteToken(urls.destroyMessage, '__CONVERSATION_ID__', state.activeConversationId),
            '__MESSAGE_ID__',
            messageId
        );
        try {
            const payload = await requestJson(url, { method: 'DELETE' });
            state.messages = state.messages.map((item) => String(item.id) === String(messageId) ? payload.message : item);
            state.actionMenuMessageId = null;
            state.actionVisibleMessageId = null;
            closeMessageDeleteModal();
            renderMessages({ preserveScroll: true });
            showToast('Pesan dihapus untuk semua peserta.');
        } catch (error) {
            showToast(error.message || 'Pesan gagal dihapus.', 'error');
        }
    }

    async function copyMessage(messageId) {
        const message = state.messages.find((item) => String(item.id) === String(messageId));
        if (!message) return;
        const text = String(message.body || message.attachmentUrl || '').trim();
        if (!text) {
            showToast('Tidak ada teks yang bisa disalin.', 'error');
            return;
        }

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(text);
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
            }
            state.actionMenuMessageId = null;
            renderMessages({ preserveScroll: true });
            showToast('Pesan disalin.');
        } catch (_) {
            showToast('Pesan tidak dapat disalin.', 'error');
        }
    }

    let longPressTimer = null;
    let longPressStart = null;
    let longPressMessageId = null;
    let longPressClickGuard = null;

    function clearLongPress() {
        if (longPressTimer) window.clearTimeout(longPressTimer);
        longPressTimer = null;
        longPressStart = null;
        longPressMessageId = null;
    }

    elements.messages.addEventListener('pointerdown', (event) => {
        if (!isMobile() || event.pointerType === 'mouse') return;
        const bubble = event.target.closest('.chat-message-bubble[data-message-id]');
        if (!bubble || event.target.closest('button, a, input, textarea, audio, video')) return;

        clearLongPress();
        longPressMessageId = bubble.dataset.messageId;
        longPressStart = { x: event.clientX, y: event.clientY };
        longPressTimer = window.setTimeout(() => {
            const messageId = String(longPressMessageId);

            longPressClickGuard = {
                messageId,
                expiresAt: Date.now() + 800
            };

            state.actionVisibleMessageId = messageId;
            state.actionMenuMessageId = messageId;

            renderMessages({ preserveScroll: true });
            clearLongPress();
        }, 560);
    }, { passive: true });

    elements.messages.addEventListener('pointermove', (event) => {
        if (!longPressStart) return;
        if (Math.abs(event.clientX - longPressStart.x) > 12 || Math.abs(event.clientY - longPressStart.y) > 12) {
            clearLongPress();
        }
    }, { passive: true });
    ['pointerup', 'pointercancel', 'pointerleave'].forEach((eventName) => {
        elements.messages.addEventListener(eventName, clearLongPress, { passive: true });
    });
    elements.messages.addEventListener('contextmenu', (event) => {
        if (isMobile() && event.target.closest('.chat-message-row')) event.preventDefault();
    });

    elements.messages.addEventListener('click', (event) => {
        if (longPressClickGuard) {
            const row = event.target.closest('[data-message-row]');
            const sameMessage = row &&
                String(row.dataset.messageRow) === longPressClickGuard.messageId;

            const guardActive = Date.now() <= longPressClickGuard.expiresAt;

            if (guardActive && sameMessage) {
                longPressClickGuard = null;
                event.preventDefault();
                return;
            }

            if (!guardActive) {
                longPressClickGuard = null;
            }
        }
        const toggle = event.target.closest('[data-message-action-toggle]');
        if (toggle) {
            const messageId = String(toggle.dataset.messageActionToggle);
            state.actionMenuMessageId = state.actionMenuMessageId === messageId ? null : messageId;
            state.actionVisibleMessageId = messageId;
            renderMessages({ preserveScroll: true });
            return;
        }

        const action = event.target.closest('[data-message-action]');
        if (action) {
            const messageId = String(action.dataset.messageId);
            state.actionMenuMessageId = null;
            if (action.dataset.messageAction === 'edit') {
                state.editingMessageId = messageId;
                state.actionVisibleMessageId = null;
                renderMessages({ preserveScroll: true });
                const textarea = elements.messages.querySelector(`[data-edit-message-form="${CSS.escape(messageId)}"] textarea`);
                textarea?.focus();
            } else if (action.dataset.messageAction === 'delete') {
                openMessageDeleteModal(messageId);
            } else if (action.dataset.messageAction === 'hide') {
                hideMessageForMe(messageId);
            } else if (action.dataset.messageAction === 'copy') {
                copyMessage(messageId);
            } else if (action.dataset.messageAction === 'report') {
                openReportModal(messageId);
            }
            return;
        }

        if (event.target.closest('[data-message-edit-cancel]')) {
            state.editingMessageId = null;
            state.actionVisibleMessageId = null;
            renderMessages({ preserveScroll: true });
            return;
        }

        // Jangan render ulang selama pengguna berinteraksi
        // dengan form edit agar teks yang sedang diketik tidak hilang.
        if (event.target.closest('[data-edit-message-form]')) return;

        if (!event.target.closest('.chat-message-action-wrap')) {
            const menuIsOpen = Boolean(state.actionMenuMessageId) ||
                (isMobile() && Boolean(state.actionVisibleMessageId));

            if (!menuIsOpen) return;

            state.actionMenuMessageId = null;

            if (isMobile()) {
                state.actionVisibleMessageId = null;
            }

            renderMessages({ preserveScroll: true });
        }
    });

    elements.messages.addEventListener('submit', (event) => {
        const form = event.target.closest('[data-edit-message-form]');
        if (!form) return;
        event.preventDefault();
        saveMessageEdit(form);
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('#chatRoomMenuWrap')) closeRoomMenu();
        if (state.actionMenuMessageId && !event.target.closest('.chat-message-action-wrap')) {
            state.actionMenuMessageId = null;
            if (isMobile()) state.actionVisibleMessageId = null;
            renderMessages({ preserveScroll: true });
        }
    });

    async function deleteConversation() {
        const conversation = state.activeConversation;
        if (!conversation) return;

        const confirmed = window.confirm(
            `Hapus chat dengan ${conversation.peerName} dari daftar kamu? Riwayat di akun lawan bicara tidak akan ikut terhapus.`
        );
        if (!confirmed) return;

        try {
            const url = replaceRouteToken(urls.destroy, '__CONVERSATION_ID__', conversation.id);
            await requestJson(url, { method: 'DELETE' });
            leaveConversationChannel();

            state.conversations = state.conversations.filter(
                (item) => String(item.id) !== String(conversation.id)
            );
            state.activeConversationId = null;
            state.activeConversation = null;
            state.messages = [];
            renderConversationList();
            renderRoom();
            syncMobilePanes();
            showToast('Chat dihapus dari daftar kamu.');
        } catch (error) {
            showToast(error.message || 'Chat gagal dihapus.', 'error');
        }
    }

    async function toggleBlock() {
        const conversation = state.activeConversation;
        if (!conversation) return;
        const blockedByMe = Boolean(conversation.isBlockedByMe);
        const url = replaceRouteToken(blockedByMe ? urls.unblock : urls.block, '__USER_ID__', conversation.peerUserId);
        try {
            await requestJson(url, { method: blockedByMe ? 'DELETE' : 'POST' });
            showToast(blockedByMe
                ? `Blokir ${conversation.peerName} dibuka.`
                : `${conversation.peerName} diblokir dari chat.`);
            await openConversation(conversation.id);
        } catch (error) {
            showToast(error.message || 'Gagal memperbarui status blokir.', 'error');
        }
    }

    function openReportModal(messageId = null) {
        state.reportMessageId = messageId ? String(messageId) : null;
        const title = document.getElementById('chatReportTitle');
        if (title) title.textContent = state.reportMessageId ? 'Laporkan Pesan' : 'Laporkan Percakapan';
        elements.reportReason.value = '';
        elements.reportModal.classList.remove('chat-hidden');
        elements.reportReason.focus();
    }

    function closeReportModal() {
        elements.reportModal.classList.add('chat-hidden');
        state.reportMessageId = null;
        const title = document.getElementById('chatReportTitle');
        if (title) title.textContent = 'Laporkan Percakapan';
    }

    async function submitReport(event) {
        event.preventDefault();
        if (!state.activeConversation) return;
        const reason = elements.reportReason.value.trim();
        if (reason.length < 5) {
            showToast('Jelaskan laporan minimal 5 karakter.', 'error');
            return;
        }
        elements.reportSubmit.disabled = true;
        elements.reportSubmit.textContent = 'Mengirim...';
        try {
            let url;
            if (state.reportMessageId) {
                url = replaceRouteToken(
                    replaceRouteToken(urls.reportMessage, '__CONVERSATION_ID__', state.activeConversation.id),
                    '__MESSAGE_ID__',
                    state.reportMessageId
                );
            } else {
                url = replaceRouteToken(urls.report, '__CONVERSATION_ID__', state.activeConversation.id);
            }
            await requestJson(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason }),
            });
            const messageReport = Boolean(state.reportMessageId);
            closeReportModal();
            showToast(messageReport ? 'Laporan pesan dikirim ke moderator.' : 'Laporan chat dikirim ke moderator.');
        } catch (error) {
            showToast(error.message || 'Gagal mengirim laporan.', 'error');
        } finally {
            elements.reportSubmit.disabled = false;
            elements.reportSubmit.textContent = 'Kirim Laporan';
        }
    }

    elements.search.addEventListener('input', (event) => {
        state.searchTerm = event.target.value || '';
        renderConversationList();
    });

    elements.list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-conversation-id]');
        if (button) openConversation(button.dataset.conversationId);
    });

    elements.reportForm.addEventListener('submit', submitReport);
    document.getElementById('chatDeleteMessageCancel')?.addEventListener('click', closeMessageDeleteModal);
    document.getElementById('chatDeleteMessageModal')?.addEventListener('click', (event) => {
        if (event.target.id === 'chatDeleteMessageModal') closeMessageDeleteModal();
    });
    document.getElementById('chatDeleteForMe')?.addEventListener('click', () => {
        const id = state.pendingDeleteMessageId;
        if (id) hideMessageForMe(id);
        closeMessageDeleteModal();
    });
    document.getElementById('chatDeleteForEveryone')?.addEventListener('click', () => {
        const id = state.pendingDeleteMessageId;
        if (id) deleteSingleMessage(id);
    });
    document.getElementById('chatReportClose').addEventListener('click', closeReportModal);
    document.getElementById('chatReportCancel').addEventListener('click', closeReportModal);
    elements.reportModal.addEventListener('click', (event) => {
        if (event.target === elements.reportModal) closeReportModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeReportModal();
    });
    window.addEventListener('resize', syncMobilePanes);

    // Polling ringan menjaga pesan dan tanda baca/terkirim tetap terbarui.
    // Tahap real-time berikutnya dapat mengganti polling ini dengan broadcasting.
    window.setInterval(async () => {
        if (document.hidden) return;

        if (state.activeConversationId && !state.loadingMessages && !state.sending && !state.editingMessageId) {
            const activeId = String(state.activeConversationId);
            try {
                const url = replaceRouteToken(urls.messages, '__CONVERSATION_ID__', activeId);
                const payload = await requestJson(url);
                if (String(state.activeConversationId) !== activeId) return;

                state.activeConversation = payload.conversation;
                const incomingMessages = Array.isArray(payload.messages) ? payload.messages : state.messages;
                const messagesChanged = JSON.stringify(incomingMessages) !== JSON.stringify(state.messages);
                state.messages = incomingMessages;
                state.conversations = state.conversations.map((item) =>
                    String(item.id) === activeId ? payload.conversation : item
                );
                renderConversationList();
                if (messagesChanged) renderMessages({ preserveScroll: true });
            } catch (error) {
                // Temporary network errors do not interrupt an open conversation.
            }
        } else if (!state.activeConversationId) {
            try {
                const payload = await requestJson(urls.list);
                state.conversations = Array.isArray(payload.conversations) ? payload.conversations : [];
                renderConversationList();
            } catch (error) {
                // Keep the currently rendered list until the next refresh.
            }
        }
    }, 7000);

    loadConversations();
})();
</script>
@endpush
