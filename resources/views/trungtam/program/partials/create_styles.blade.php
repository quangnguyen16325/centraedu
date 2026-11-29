    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif
        }

        .wz-steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin-bottom: 24px;
            background: linear-gradient(135deg, rgba(255, 255, 255, .95), rgba(255, 255, 255, .85));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px 28px;
            border: 1px solid rgba(226, 232, 240, .8);
            box-shadow: 0 4px 24px rgba(0, 0, 0, .04);
            box-sizing: border-box;
        }

        .wz-step {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #94a3b8;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s cubic-bezier(.4, 0, .2, 1);
            position: relative;
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            min-height: auto;
            flex-shrink: 0;
        }

        .wz-line {
            display: block;
            width: 72px;
            height: 3px;
            background: #e2e8f0;
            border-radius: 4px;
            margin: 0 10px;
            transition: all .5s;
            flex: 0 1 72px;
        }

        .wz-step.active {
            color: var(--primary-color, #1E3A8A);
            font-weight: 700;
            transform: scale(1.02);
        }

        .wz-step.done {
            color: #047857;
            font-weight: 600;
        }

        .wz-step .num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            border: 2px solid #e2e8f0;
            background: #fff;
            transition: all .3s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .wz-step.active .num {
            background: var(--primary-color, #1E3A8A);
            color: #fff;
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .35);
            animation: stepPulse 2s infinite;
        }

        .wz-step.done .num {
            background: #d1fae5;
            color: #047857;
            border-color: #a7f3d0;
            box-shadow: 0 2px 6px rgba(16, 185, 129, .15);
        }

        .wz-line {
            width: 72px;
            height: 3px;
            background: #e2e8f0;
            border-radius: 4px;
            margin: 0 10px;
            transition: all .5s;
        }

        .wz-line.done {
            background: #a7f3d0;
        }

        @keyframes stepPulse {
            0%,
            100% {
                box-shadow: 0 4px 16px rgba(var(--primary-rgb, 30, 58, 138), .35)
            }

            50% {
                box-shadow: 0 4px 24px rgba(var(--primary-rgb, 30, 58, 138), .5)
            }
        }

        .wz-panel {
            display: none;
            animation: fadeSlideIn .4s ease
        }

        .wz-panel.active {
            display: block
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(12px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .wz-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, .98), rgba(248, 250, 252, .95));
            backdrop-filter: blur(12px);
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, .7);
            padding: 28px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
            transition: all .2s
        }

        .wz-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, .06)
        }

        .wz-card h5 {
            margin: 0 0 20px;
            font-weight: 800;
            font-size: 16px;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px
        }

        .wz-card h5 .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px
        }

        .icon-info {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1), rgba(var(--primary-rgb), 0.2));
            color: var(--primary-color)
        }

        .icon-content {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1), rgba(var(--primary-rgb), 0.2));
            color: var(--primary-color)
        }

        .icon-cert {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #d97706
        }

        .icon-done {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #059669
        }

        .wz-form-group {
            margin-bottom: 16px
        }

        .wz-form-group label {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            display: block;
            text-transform: uppercase;
            letter-spacing: .5px
        }

        .form-control,
        textarea.form-control,
        input.form-control,
        select.form-control {
            border-radius: 10px !important;
            border: 1px solid #dbe3ee !important;
            font-size: 13px !important;
            transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease !important;
            background: #fff !important;
            box-shadow: none !important;
            outline: none !important;
        }

        .form-control:hover,
        textarea.form-control:hover,
        input.form-control:hover,
        select.form-control:hover {
            border-color: #cbd5e1 !important;
        }

        .form-control:focus,
        textarea.form-control:focus,
        input.form-control:focus,
        select.form-control:focus {
            border-color: #94a3b8 !important;
            border-width: 1px !important;
            outline: none !important;
            background: #fff !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, .15) !important;
        }

        #maChuongTrinh[readonly] {
            background: #f8fafc !important;
            color: #64748b !important;
            cursor: not-allowed;
        }

        .wz-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .wz-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px
        }

        .wz-btn {
            padding: 11px 24px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all .2s cubic-bezier(.4, 0, .2, 1);
            letter-spacing: .2px;
            white-space: nowrap;
            text-decoration: none;
            box-sizing: border-box;
        }

        .wz-btn-primary {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            color: #fff;
            box-shadow: 0 4px 16px rgba(var(--primary-rgb), .3)
        }

        .wz-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(var(--primary-rgb), .4)
        }

        .wz-btn-outline {
            background: rgba(255, 255, 255, .9);
            color: #64748b;
            border: 2px solid #e2e8f0;
            backdrop-filter: blur(8px)
        }

        .wz-btn-outline:hover {
            border-color: var(--primary-light);
            color: var(--primary-color);
            background: rgba(var(--primary-rgb), 0.05)
        }

        .wz-btn-success {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, .3)
        }

        .wz-btn-success:hover {
            transform: translateY(-1px)
        }

        .wz-btn-red {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: #fff;
            box-shadow: 0 4px 10px rgba(220, 38, 38, .25)
        }

        .wz-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .cert-editor-wrap {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 14px;
        }
        .cert-toolbar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }
        .cert-tool-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            transition: all .2s cubic-bezier(.4, 0, .2, 1);
            user-select: none;
        }
        .cert-tool-btn:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
            color: #0f172a;
            transform: translateY(-1px);
        }
        .cert-tool-btn.active {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 2px 8px rgba(37,99,235,.25);
        }
        .cert-canvas-container {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            overflow: auto;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            position: relative;
            min-height: 480px;
        }
        .cert-canvas {
            width: 800px;
            height: 565px;
            min-width: 800px;
            min-height: 565px;
            position: relative;
            background-color: #ffffff;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 10px 30px rgba(15,23,42,0.12);
            border-radius: 8px;
            overflow: hidden;
            user-select: none;
        }
        .cert-canvas.cert-default-frame {
            border: 10px solid #f8f6f0;
            outline: 2px solid #b45309;
            outline-offset: -12px;
            background: radial-gradient(circle at center, #ffffff 60%, #faf8f5 100%);
        }
        .cert-canvas.cert-default-frame::after {
            content: '';
            position: absolute;
            top: 18px;
            left: 18px;
            right: 18px;
            bottom: 18px;
            border: 1px dashed #d97706;
            pointer-events: none;
            opacity: 0.6;
        }
        .cert-layer {
            position: absolute;
            cursor: move;
            user-select: none;
            touch-action: none;
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border: 1.5px dashed transparent;
            border-radius: 6px;
            transition: border-color .15s ease, background-color .15s ease;
            white-space: nowrap;
            box-sizing: border-box;
            z-index: 10;
        }
        .cert-layer:hover {
            border-color: #93c5fd;
            background-color: rgba(239, 246, 255, 0.5);
        }
        .cert-layer.selected {
            border-color: #2563eb !important;
            background-color: rgba(219, 234, 254, 0.45) !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
            z-index: 20;
        }
        .cert-layer .layer-badge {
            position: absolute;
            top: -18px;
            left: 0;
            background: #2563eb;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 4px;
            pointer-events: none;
            opacity: 0;
            transition: opacity .15s;
            white-space: nowrap;
        }
        .cert-layer:hover .layer-badge,
        .cert-layer.selected .layer-badge {
            opacity: 1;
        }
        .cert-layer.preview-mode {
            cursor: default !important;
            border: none !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }
        .cert-layer.preview-mode .layer-badge {
            display: none !important;
        }
        .cert-resize-handle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #ffffff;
            border: 2px solid #2563eb;
            border-radius: 50%;
            z-index: 30;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            touch-action: none;
            box-sizing: border-box;
            transition: transform 0.1s ease;
        }
        .cert-resize-handle:hover {
            background: #2563eb;
            transform: scale(1.3);
        }
        .cert-resize-handle.nw {
            top: -5px;
            left: -5px;
            cursor: nwse-resize;
        }
        .cert-resize-handle.ne {
            top: -5px;
            right: -5px;
            cursor: nesw-resize;
        }
        .cert-resize-handle.se {
            bottom: -5px;
            right: -5px;
            cursor: nwse-resize;
        }
        .cert-resize-handle.sw {
            bottom: -5px;
            left: -5px;
            cursor: nesw-resize;
        }
        .cert-inspector {
            display: none;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .cert-inspector.active {
            display: flex;
        }
        .cert-inspector-label {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-right: 4px;
        }
        .cert-inspector input[type="text"],
        .cert-inspector input[type="number"] {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 5px 8px;
            font-size: 12px;
        }
        .cert-inspector input[type="color"] {
            width: 32px;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 2px;
            cursor: pointer;
        }

        .new-subj-grid {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-start;
        }
        .new-subj-col-name {
            flex: 2 1 220px;
            margin-bottom: 0 !important;
        }
        .new-subj-col-code {
            flex: 1 1 130px;
            margin-bottom: 0 !important;
        }
        .new-subj-col-btns {
            margin-bottom: 0 !important;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 768px) {
            .new-subj-grid {
                flex-direction: column;
                gap: 12px;
            }
            .new-subj-col-name,
            .new-subj-col-code,
            .new-subj-col-btns {
                width: 100%;
                flex: none;
            }
            .new-subj-btn-label {
                display: none !important;
            }
            .new-subj-col-btns > div {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
                gap: 10px;
            }
            #step2 #newSubjectForm .new-subj-col-btns button {
                width: 100% !important;
                height: 42px !important;
                min-height: 42px !important;
                font-size: 13px !important;
                font-weight: 700 !important;
                border-radius: 10px !important;
                justify-content: center;
            }
        }

        .subj-block {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            overflow: hidden;
            transition: all .2s ease;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .subj-block:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }

        .subj-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            min-width: 0;
            box-shadow: none !important;
        }

        .subj-title-group {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .subj-main-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: #0f172a;
            font-size: 15px;
            line-height: 1.2;
            flex-wrap: nowrap;
        }

        .subj-main-title > span:last-child {
            flex: 1;
            min-width: 0;
            word-break: break-word;
        }

        .subj-code-wrap {
            display: flex;
            align-items: center;
            padding-left: 36px;
        }

        .subj-code-chip {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            line-height: 1.3;
        }

        .subj-head button {
            flex: 0 0 auto
        }

        .subj-num {
            background: #1e293b !important;
            color: #ffffff !important;
            width: 26px !important;
            height: 26px !important;
            min-width: 26px !important;
            border-radius: 50% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .subj-body {
            padding: 12px 24px 16px
        }

        .lesson-block {
            background: linear-gradient(145deg, #fff, #f8fafc);
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            margin-bottom: 14px;
            overflow: hidden;
            transition: all .2s
        }

        .lesson-block:hover {
            border-color: #93c5fd;
            box-shadow: 0 4px 16px rgba(59, 130, 246, .08)
        }

        .lesson-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-bottom: 1px solid #bae6fd
        }

        .lesson-head .title {
            flex: 1 1 auto;
            min-width: 0;
            font-size: 13px;
            font-weight: 700;
            color: #0c4a6e;
            display: flex;
            align-items: center;
            gap: 8px
        }

        .lesson-head .title > span:first-child {
            flex: 0 0 auto
        }

        /* Fluid: input tên buổi co giãn theo container, không dùng width cứng */
        .lesson-head .title input[type="text"] {
            flex: 1 1 0;
            min-width: 0;
            width: 0
        }

        .lesson-head .lesson-actions {
            flex: 0 0 auto;
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 6px
        }

        .lesson-head {
            padding-left: 16px !important;
            padding-right: 16px !important
        }

        .lesson-body {
            padding: 12px 16px
        }

        .lesson-actions button:not(.cnt-act-btn-text-del):not(.cnt-act-btn) {
            background: none;
            border: none;
            font-size: 12px;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 8px;
            transition: all .15s;
        }

        .lesson-actions button:not(.cnt-act-btn-text-del):not(.cnt-act-btn):hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .cnt-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fff, #f8fafc);
            border: 1.5px solid #e2e8f0;
            margin-bottom: 8px;
            font-size: 12px;
            transition: all .2s;
            flex-wrap: nowrap;
        }

        .cnt-item:hover {
            border-color: var(--primary-light);
            box-shadow: 0 2px 8px rgba(var(--primary-rgb), .06);
            transform: translateX(2px)
        }

        .cnt-del {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 26px !important;
            height: 26px !important;
            border-radius: 8px !important;
            border: 1px solid #fee2e2 !important;
            background: #fef2f2 !important;
            color: #ef4444 !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
            margin-left: auto !important;
            transition: all .15s ease !important;
            padding: 0 !important;
            line-height: 1 !important;
            box-shadow: none !important;
            outline: none !important;
        }

        .cnt-del:hover {
            background: #ef4444 !important;
            color: #fff !important;
            border-color: #ef4444 !important;
        }

        .mh-file-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin: 3px;
            transition: all .15s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            vertical-align: middle;
        }

        .mh-file-chip.is-existing {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .mh-file-chip.is-lib {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .mh-file-chip.is-uploaded {
            background: #fff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
        }

        .mh-file-chip.is-removed {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #94a3b8;
            text-decoration: line-through;
            opacity: 0.7;
        }

        .mh-file-chip .mh-file-link,
        .mh-file-chip .mh-file-title {
            color: inherit;
            text-decoration: none;
            font-weight: 600;
        }

        .mh-file-chip .mh-file-link:hover {
            text-decoration: underline;
        }

        .mh-file-chip .mh-file-del {
            width: 24px;
            height: 24px;
            min-width: 24px;
            padding: 0;
            margin: 0 0 0 6px;
            border-radius: 7px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #ef4444;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s ease;
            box-sizing: border-box;
            outline: none;
            line-height: 1;
            flex-shrink: 0;
        }

        .mh-file-chip .mh-file-del:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(239, 68, 68, 0.15);
        }

        .mh-file-chip .mh-file-undo {
            background: none;
            border: none;
            color: #2563eb;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            margin-left: 4px;
        }

        .cnt-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .06)
        }

        .cnt-icon-video {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #2563eb
        }

        .cnt-icon-audio {
            background: linear-gradient(135deg, #fce7f3, #fbcfe8);
            color: #db2777
        }

        .cnt-icon-scorm {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #059669
        }

        .cnt-icon-xapi {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #d97706
        }

        .cnt-icon-doc {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4338ca
        }

        .cnt-icon-exam {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #dc2626
        }

        .cnt-icon-center_exam {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #dc2626
        }

        .cnt-icon-hw {
            background: rgba(var(--primary-rgb), 0.1);
            color: var(--primary-color)
        }

        .cnt-info {
            flex: 1 1 0;
            min-width: 0;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cnt-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            margin-left: auto;
        }

        .cnt-meta {
            height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            letter-spacing: .5px;
            box-sizing: border-box;
        }

        .cnt-act-btn {
            width: 28px;
            height: 28px;
            min-width: 28px;
            padding: 0;
            margin: 0;
            border-radius: 8px;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s ease;
            box-sizing: border-box;
            outline: none;
            line-height: 1;
        }

        .cnt-act-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);
        }

        .cnt-act-btn-preview {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
        }

        .cnt-act-btn-preview.is-preview {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #10b981;
        }

        .cnt-act-btn-preview.is-preview:hover {
            background: #d1fae5;
            border-color: #34d399;
            color: #047857;
        }

        .cnt-act-btn-preview:not(.is-preview):hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #334155;
        }

        .cnt-act-btn-edit {
            background: #fff7ed;
            border-color: #fed7aa;
            color: #ea580c;
        }

        .cnt-act-btn-edit:hover {
            background: #ffedd5;
            border-color: #fb923c;
            color: #c2410c;
        }

        .cnt-act-btn-del {
            background: #fef2f2;
            border-color: #fecaca;
            color: #ef4444;
        }

        .cnt-act-btn-del:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .cnt-act-btn-text-del {
            padding: 5px 12px !important;
            height: 30px !important;
            border-radius: 8px !important;
            border: 1px solid #fecaca !important;
            background: #fef2f2 !important;
            color: #ef4444 !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            transition: all .15s ease !important;
            outline: none !important;
            box-sizing: border-box !important;
            line-height: 1 !important;
        }

        .cnt-act-btn-text-del:hover {
            background: #fee2e2 !important;
            border-color: #fca5a5 !important;
            color: #b91c1c !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 2px 6px rgba(239, 68, 68, .12) !important;
        }

        /* Responsive Inline Content Editor */
        .inline-editor-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
            position: relative;
            margin: 14px 0 24px !important;
        }

        .inline-editor-head {
            margin-top: 0;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
        }

        .inline-editor-field {
            margin-bottom: 15px;
        }

        .inline-editor-url-row {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 15px;
        }

        .inline-editor-url-field {
            flex: 1;
            min-width: 0;
        }

        .inline-editor-card .form-control,
        .inline-editor-card input[type="text"],
        .inline-editor-card select {
            height: 42px !important;
            font-size: 13.5px !important;
            padding: 10px 14px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            background: #ffffff !important;
            box-sizing: border-box !important;
        }

        .inline-editor-card textarea.form-control,
        .inline-editor-card textarea {
            height: auto !important;
            min-height: 90px !important;
            font-size: 13.5px !important;
            padding: 10px 14px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            color: #0f172a !important;
            background: #ffffff !important;
            box-sizing: border-box !important;
        }

        .inline-editor-card label:not(.inline-checkbox-label) {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            margin-bottom: 6px !important;
        }

        .inline-editor-card .inline-checkbox-label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            cursor: pointer !important;
            margin: 0 !important;
            line-height: 1 !important;
            user-select: none !important;
        }

        .inline-editor-card .inline-checkbox-label input[type="checkbox"] {
            width: 17px !important;
            height: 17px !important;
            margin: 0 !important;
            padding: 0 !important;
            cursor: pointer !important;
            flex-shrink: 0 !important;
            accent-color: #3b82f6 !important;
            vertical-align: middle !important;
            position: relative !important;
            top: 0 !important;
        }

        .inline-editor-card .inline-checkbox-label span {
            display: inline-block !important;
            line-height: 1.2 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .inline-editor-preview-btn {
            height: 42px !important;
            border-radius: 10px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            border: 1px solid #cbd5e1 !important;
            padding: 0 18px !important;
            color: #334155 !important;
            background: #f8fafc !important;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-shrink: 0;
            box-sizing: border-box !important;
            margin: 0 !important;
        }

        .inline-editor-sources-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 13px;
            font-weight: 600;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .inline-editor-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px !important;
            padding: 0 18px !important;
            border-radius: 10px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
            margin: 0 !important;
            line-height: 1 !important;
            box-sizing: border-box;
        }

        .inline-editor-chip-upload {
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .inline-editor-chip-upload:hover {
            background: #dbeafe;
        }

        .inline-editor-chip-lib {
            color: #475569;
            background: #ffffff;
            border: 1px solid #cbd5e1;
        }

        .inline-editor-chip-lib:hover {
            background: #f1f5f9;
            color: #1e293b;
            text-decoration: none;
        }

        .inline-editor-or {
            color: #94a3b8;
            font-size: 12px;
            line-height: 36px;
            display: inline-block;
        }

        .inline-editor-preview-box {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0;
            margin-bottom: 15px;
            display: none;
            background: #000;
            width: 100%;
            overflow: hidden;
        }

        .inline-editor-lib-container {
            display: none;
            margin-bottom: 15px;
            background: #eff6ff;
            padding: 14px;
            border-radius: 12px;
            border: 1px dashed #bfdbfe;
            box-sizing: border-box;
            width: 100%;
            max-width: 100%;
        }

        .inline-editor-lib-row {
            display: flex;
            gap: 10px;
            align-items: center;
            width: 100%;
        }

        .inline-editor-lib-row .center-form-select {
            flex: 1 1 0;
            min-width: 0;
        }

        .inline-editor-lib-select {
            flex: 1 1 0;
            min-width: 0;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            background-color: #fff;
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
        }

        .inline-editor-lib-btn {
            height: 38px;
            border-radius: 8px;
            font-weight: 600;
            padding: 0 18px;
            flex-shrink: 0;
        }

        .inline-editor-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }

        .program-flashcard-editor-head{display:flex;align-items:center;gap:11px;margin-bottom:20px}
        .program-flashcard-editor-head>i{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:11px;background:#dcfce7;color:#15803d;font-size:18px}
        .program-flashcard-editor-head h5{margin:0;color:#0f172a;font-size:16px;font-weight:800}
        .program-flashcard-editor-head p{margin:3px 0 0;color:#64748b;font-size:12px}
        .program-flashcard-label{display:block;margin-bottom:8px;color:#475569;font-size:12px;font-weight:700}
        .program-flashcard-preview{margin-top:18px}
        .program-flashcard-preview-stage{padding:16px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc}
        .program-flashcard-preview-head{display:flex;align-items:center;justify-content:space-between;gap:10px;max-width:720px;margin:0 auto 12px}
        .program-flashcard-preview-head strong{color:#334155;font-size:12px}
        .program-flashcard-preview-progress{padding:5px 10px;border-radius:999px;background:#e8f7ed;color:#15803d;font-size:11px;font-weight:800;white-space:nowrap}
        .program-flashcard-preview-card{display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;width:min(100%,720px);min-height:220px;padding:24px;border:1px solid #dbe4ef;border-radius:16px;background:#fff;box-shadow:0 10px 28px rgba(15,23,42,.07);cursor:pointer;transition:transform .2s,box-shadow .2s,border-color .2s}
        .program-flashcard-preview-stage .program-flashcard-preview-card{margin-left:auto!important;margin-right:auto!important}
        .program-flashcard-preview-card:hover{transform:translateY(-2px);border-color:#86efac;box-shadow:0 14px 32px rgba(15,23,42,.1)}
        .program-flashcard-preview-card:focus-visible{outline:3px solid rgba(22,163,74,.25);outline-offset:3px}
        .program-flashcard-preview-card.is-flipped{background:#f0fdf4;border-color:#bbf7d0}
        .program-flashcard-preview-side{color:#64748b;font-size:10px;font-weight:800;letter-spacing:.1em}
        .program-flashcard-preview-text{color:#0f172a;font-size:clamp(20px,2vw,28px);font-weight:800;line-height:1.4;text-align:center;white-space:pre-wrap;overflow-wrap:anywhere}
        .program-flashcard-preview-hint{color:#94a3b8;font-size:11px}
        .program-flashcard-preview-nav{display:flex;justify-content:center;gap:8px;margin-top:14px}
        .program-flashcard-preview-nav .center-form-button:disabled{opacity:.45;background:#f8fafc}
        .program-flashcard-note{display:flex;align-items:flex-start;gap:10px;margin-top:16px;padding:12px 14px;border:1px solid #dbeafe;border-radius:11px;background:#f8fbff;color:#475569;font-size:12px;line-height:1.6}
        .program-flashcard-note i{margin-top:2px;color:#2563eb;font-size:14px}
        .program-flashcard-actions{display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:18px}
        @media(max-width:640px){.program-flashcard-preview-stage{padding:12px}.program-flashcard-preview-card{min-height:180px}.program-flashcard-actions .center-form-button{flex:1}}
        .program-flashcard-copy-note{margin:0 0 16px;color:#475569;font-size:12px;line-height:1.6}
        .program-dialogue-copy-text{width:100%;min-height:240px;padding:14px 16px;border:1px solid #cbd5e1;border-radius:12px;background:#fff;color:#1e293b;font-size:15px;line-height:1.7;resize:vertical;box-sizing:border-box}
        .program-flashcard-row{overflow:hidden;margin-bottom:12px;border:1px solid #dbe4ef;border-radius:14px;background:#fff;box-shadow:0 3px 12px rgba(15,23,42,.04)}
        .program-flashcard-row-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;border-bottom:1px solid #e8eef5;background:#f8fafc}
        .program-flashcard-row-title{display:flex;align-items:center;gap:10px;color:#1e293b;font-size:14px}
        .program-flashcard-row-title i{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:9px;background:#dcfce7;color:#15803d;font-size:14px}
        .program-flashcard-row-head .center-form-button--danger{min-height:34px;padding:0 12px;border-radius:9px}
        .program-flashcard-row-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:16px}
        .program-flashcard-row-field{display:block;min-width:0;margin:0;color:#64748b;font-size:12px;font-weight:700}
        .program-flashcard-row-field span{display:block;margin-bottom:7px}
        .program-flashcard-row-field textarea.form-control{width:100%;min-height:100px;padding:11px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#1e293b;font-size:14px;font-weight:500;line-height:1.5;resize:vertical;box-shadow:none}
        .program-flashcard-row-field textarea.form-control:focus{border-color:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.12)}
        .program-flashcard-copy-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:18px}
        .program-flashcard-copy-actions-end{display:flex;gap:8px;flex-wrap:wrap}
        @media(max-width:640px){.program-flashcard-row-fields{grid-template-columns:1fr;gap:12px;padding:14px}.program-flashcard-copy-actions>.center-form-button,.program-flashcard-copy-actions-end{width:100%}.program-flashcard-copy-actions-end .center-form-button{flex:1}}

        @media (max-width: 576px) {
            .inline-editor-card {
                padding: 14px;
            }

            .inline-editor-url-row {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .inline-editor-preview-btn {
                width: 100%;
                justify-content: center;
            }

            .inline-editor-sources-row {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .inline-editor-chip {
                width: 100%;
                justify-content: center;
                text-align: center;
            }

            .inline-editor-or {
                display: none;
            }

            .inline-editor-lib-row {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .inline-editor-lib-select {
                width: 100% !important;
                max-width: 100% !important;
                font-size: 12px !important;
            }

            .inline-editor-lib-btn {
                width: 100% !important;
                justify-content: center !important;
            }

            .inline-editor-footer {
                gap: 8px;
            }

            .inline-editor-footer button {
                flex: 1;
                justify-content: center;
            }
        }

        .pg-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, .6);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            backdrop-filter: blur(8px);
            padding: 40px 20px
        }

        .pg-overlay.show {
            display: flex
        }

        .pg-modal {
            margin: auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            width: 90%;
            max-width: 960px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 24px 48px rgba(15, 23, 42, .22);
            animation: modalPop .3s cubic-bezier(.34, 1.56, .64, 1)
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(.92) translateY(10px)
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0)
            }
        }

        .pg-modal-head {
            background: #fff;
            color: #172033;
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 16px 16px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        .pg-modal-head h4 {
            margin: 0;
            font-weight: 800;
            font-size: 17px;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: inherit;
        }

        .pg-modal-body {
            padding: 20px 24px
        }

        .pg-modal-title-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #fef2f2;
            color: var(--primary-color);
            font-size: 14px
        }

        .pg-modal-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #f8fafc;
            color: #64748b;
            font-size: 20px;
            line-height: 1;
            cursor: pointer
        }

        #contentModal .pg-modal-head {
            background: #fff !important;
            color: #172033 !important;
        }

        #contentModal .pg-modal-head h4 {
            color: #172033 !important;
        }

        #createHwPanel {
            color: #334155;
            font-size: 13px;
        }

        #createHwPanel label {
            color: #52657d;
            font-size: 12px;
            font-weight: 700;
        }

        #createHwPanel .form-control {
            min-height: 42px;
            border-color: #dbe4ef;
            border-radius: 12px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        #createHwPanel .form-control:focus {
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(100, 116, 139, .15);
            outline: 0;
        }

        #createHwPanel input[type="radio"] { accent-color: #475569; }
        #createHwPanel textarea { min-height: 92px; }

        #createHwPanel .bt-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 18px;
            padding: 16px 18px;
        }

        #createHwPanel .bt-form-section--dashed { border-style: dashed; }
        #createHwPanel .bt-section-heading,
        #createHwPanel .bt-quiz-heading {
            align-items: center;
            display: flex;
            gap: 12px;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        #createHwPanel .bt-section-add-btn {
            align-items: center;
            background: #fff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            color: #334155 !important;
            display: inline-flex;
            flex: 0 0 auto;
            font-size: 13px !important;
            font-weight: 700 !important;
            gap: 6px;
            height: 36px !important;
            justify-content: center;
            line-height: 1 !important;
            margin: 0 !important;
            padding: 0 14px !important;
            white-space: nowrap;
        }

        #createHwPanel .bt-section-add-btn:hover { background: #f8fafc !important; border-color: #94a3b8 !important; color: #0f172a !important; }
        #createHwPanel .bt-quiz-actions { display: grid; gap: 8px; grid-template-columns: repeat(2, 160px); }
        #createHwPanel .bt-quiz-action {
            align-items: center;
            border-radius: 9px !important;
            display: inline-flex;
            font-size: 12px !important;
            font-weight: 700 !important;
            gap: 7px;
            height: 38px;
            justify-content: center;
            margin: 0 !important;
            padding: 0 14px !important;
            white-space: nowrap;
            width: 100%;
        }

        #createHwPanel .bt-quiz-action--secondary { background: #fff !important; border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), .28) !important; color: var(--primary-color, #1E3A8A) !important; }
        #createHwPanel .bt-quiz-action--secondary:hover { background: rgba(var(--primary-rgb, 30, 58, 138), .05) !important; border-color: var(--primary-color, #1E3A8A) !important; }
        #createHwPanel .bt-quiz-action--primary { background: #1e293b !important; border: 1px solid transparent !important; box-shadow: 0 6px 14px rgba(15, 23, 42, .14); color: #fff !important; }
        #createHwPanel .bt-quiz-action--primary:hover { background: #0f172a !important; box-shadow: 0 8px 18px rgba(15, 23, 42, .2); color: #fff !important; }

        #createHwPanel .bt-question-picker { background: #fff; border: 1px solid #dbe3ee !important; border-radius: 12px !important; box-shadow: 0 8px 20px rgba(15, 23, 42, .05) !important; margin-top: 12px; padding: 16px !important; }
        #createHwPanel .bt-question-picker__toolbar { align-items: start; display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); margin-bottom: 14px; }
        #createHwPanel .bt-question-picker__search-box { position: relative; }
        #createHwPanel .bt-question-picker__search-box i { color: #94a3b8; left: 13px; position: absolute; top: 50%; transform: translateY(-50%); }
        #createHwPanel .bt-question-picker__search-box .form-control { padding-left: 38px !important; }
        #createHwPanel .bt-question-picker__subject label,
        #createHwPanel .bt-question-picker__field label,
        #createHwPanel .bt-question-picker__search label { display: block; line-height: 1.2; margin-bottom: 6px; }
        #createHwPanel .bt-question-picker__field .form-control,
        #createHwPanel .bt-question-picker__search .form-control { min-height: 44px; }
        #createHwPanel .bt-question-picker__subject:has(.center-ss.is-open) { position: relative; z-index: 2; }
        #createHwPanel .bt-question-picker__meta { align-items: center; display: flex; gap: 12px; justify-content: space-between; margin-bottom: 12px; }
        #createHwPanel .bt-question-picker__summary { color: #64748b !important; font-size: 12px !important; font-weight: 600 !important; }
        #createHwPanel .bt-question-picker__filters { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        #createHwPanel .bt-question-picker__filters .btn { border-radius: 8px !important; font-size: 12px !important; font-weight: 700 !important; height: 34px; margin: 0; padding: 0 13px !important; }
        #createHwPanel .bt-question-picker__bulk { align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; display: flex; gap: 10px; justify-content: space-between; margin-bottom: 12px; padding: 9px 10px; }
        #createHwPanel .bt-question-picker__bulk-summary { color: #64748b; font-size: 11px; font-weight: 600; }
        #createHwPanel .bt-question-picker__bulk-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        #createHwPanel .bt-question-picker__bulk-button { align-items: center; background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; color: #334155 !important; display: inline-flex; font-size: 11px !important; font-weight: 700 !important; gap: 6px; min-height: 32px; padding: 6px 10px !important; }
        #createHwPanel .bt-question-picker__bulk-button--select { border-color: rgba(var(--primary-rgb, 30, 58, 138), .35) !important; color: var(--primary-color, #1E3A8A) !important; }
        #createHwPanel .bt-question-picker__bulk-button:disabled { background: #f1f5f9 !important; border-color: #e2e8f0 !important; color: #94a3b8 !important; cursor: default; opacity: 1; }
        #createHwPanel .bt-question-picker__results { border: 1px solid #e2e8f0; border-radius: 10px !important; max-height: 340px !important; overflow: auto !important; }
        #createHwPanel .bt-question-picker__results .btn-primary { background: var(--primary-color, #1E3A8A) !important; border-color: var(--primary-color, #1E3A8A) !important; color: #fff !important; }
        #createHwPanel .bt-question-picker__results .btn-primary:hover { background: var(--primary-dark, #172554) !important; border-color: var(--primary-dark, #172554) !important; }
        #createHwPanel .bt-question-picker__load-more-wrap { padding-top: 14px; text-align: center; }
        #createHwPanel .bt-question-picker__load-more { align-items: center; background: #f8fafc !important; border: 1px solid #dbe3ee !important; border-radius: 999px !important; box-shadow: 0 3px 10px rgba(15, 23, 42, .07); color: #334155 !important; display: inline-flex; font-size: 12px !important; font-weight: 700 !important; gap: 8px; justify-content: center; min-height: 44px; min-width: 218px; padding: 0 18px !important; transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease; }
        #createHwPanel .bt-question-picker__load-more:hover:not(:disabled) { background: rgba(var(--primary-rgb, 30, 58, 138), .05) !important; border-color: rgba(var(--primary-rgb, 30, 58, 138), .3) !important; box-shadow: 0 5px 14px rgba(15, 23, 42, .1); color: var(--primary-color, #1E3A8A) !important; transform: translateY(-1px); }
        #createHwPanel .bt-question-picker__load-more:disabled { box-shadow: none; cursor: wait; opacity: .7; }
        #createHwPanel .bt-question-picker__load-more i { font-size: 11px; width: 12px; }

        #createHwPanel .bt-question-result-row { align-items: center; display: flex; gap: 12px; justify-content: space-between; }
        #createHwPanel .bt-question-row-actions { align-items: center; display: flex; flex: 0 0 auto; gap: 6px; }
        #createHwPanel .bt-question-action { align-items: center; border-radius: 7px !important; box-shadow: none !important; display: inline-flex !important; font-size: 12px !important; font-weight: 700 !important; gap: 6px; height: 32px !important; justify-content: center; line-height: 1 !important; margin: 0 !important; padding: 0 12px !important; white-space: nowrap; }
        #createHwPanel .bt-question-action i { align-items: center; display: inline-flex; font-size: 12px; height: 14px; justify-content: center; line-height: 1; margin: 0; width: 14px; }
        #createHwPanel .bt-question-action--view { background: #f8fafc !important; border: 1px solid #dbe3ee !important; color: #64748b !important; padding: 0 !important; width: 32px; }
        #createHwPanel .bt-question-action--group { background: #fff !important; border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), .25) !important; color: var(--primary-color, #1E3A8A) !important; min-width: 130px; }
        #createHwPanel .bt-question-action--choose { background: var(--primary-color, #1E3A8A) !important; border: 1px solid var(--primary-color, #1E3A8A) !important; color: #fff !important; min-width: 112px; }
        #createHwPanel .bt-question-action:hover { transform: translateY(-1px); }
        #createHwPanel .bt-question-action:focus { outline: 0 !important; box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .12) !important; }
        #createHwPanel .bt-selection-toolbar { align-items: center; background: #fff; border: 1px solid #dbe4ef; border-radius: 12px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; margin-bottom: 12px; padding: 10px 12px; position: sticky; top: 0; z-index: 3; }
        #createHwPanel .bt-selection-count { color: #334155; font-size: 12px; font-weight: 700; }
        #createHwPanel .bt-selection-count strong { color: var(--primary-color, #1E3A8A); font-size: 14px; }
        #createHwPanel .bt-selection-draft { background: #fff7ed; border-radius: 999px; color: #9a3412; font-size: 11px; font-weight: 700; padding: 4px 8px; }
        #createHwPanel .bt-selection-tabs { display: flex; gap: 6px; }
        #createHwPanel .bt-selection-tab { background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; color: #475569 !important; font-size: 12px !important; font-weight: 700 !important; min-height: 34px; padding: 6px 10px !important; }
        #createHwPanel .bt-selection-tab.is-active { background: #fef2f2 !important; border-color: var(--primary-color, #1E3A8A) !important; color: var(--primary-color, #1E3A8A) !important; }
        #createHwPanel .bt-selection-empty { border: 1px dashed #cbd5e1; border-radius: 10px; color: #64748b; font-size: 12px; padding: 20px; text-align: center; }
        #createHwPanel .bt-selected-card.is-collapsed > :not(.q-compact-header):not(input[type="hidden"]) { display: none; }
        #createHwPanel .bt-selected-card.is-collapsed { border-radius: 10px; box-shadow: none; margin-bottom: 8px; padding: 10px 12px; }
        #createHwPanel .bt-selected-card.is-collapsed .q-compact-header { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
        #createHwPanel .bt-selected-summary { color: #334155; flex: 1; font-size: 12px; font-weight: 600; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        #createHwPanel .bt-selected-detail-toggle { background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 7px !important; color: #475569 !important; flex: 0 0 auto; font-size: 11px !important; font-weight: 700 !important; padding: 5px 8px !important; }
        #createHwPanel .bt-question-action--choose:disabled { background: #e2e8f0 !important; border-color: #e2e8f0 !important; color: #475569 !important; cursor: default; opacity: 1; transform: none; }
        .bt-homework-toast-host { align-items: flex-end; display: flex; flex-direction: column; gap: 10px; pointer-events: none; position: fixed; right: 24px; top: 84px; width: min(440px, calc(100vw - 32px)); z-index: 2147483000; }
        .bt-homework-toast { align-items: center; background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; box-shadow: 0 12px 30px rgba(15, 23, 42, .18); color: #166534; display: flex; font-size: 13px; font-weight: 700; gap: 12px; max-width: 100%; padding: 12px 14px; pointer-events: auto; width: max-content; }
        .bt-homework-toast--removed { background: #fff7ed; border-color: #fdba74; color: #9a3412; }
        .bt-homework-toast button { background: #fff; border: 1px solid currentColor; border-radius: 7px; color: inherit; cursor: pointer; flex: 0 0 auto; font-size: 12px; font-weight: 800; padding: 5px 8px; }

        #createHwPanel .bt-icon-delete-btn { align-items: center; background: #fef2f2 !important; border: 1px solid #fecaca !important; border-radius: 8px !important; color: #ef4444 !important; display: inline-flex; height: 32px !important; justify-content: center; padding: 0 !important; width: 32px !important; }
        #createHwPanel .bt-icon-delete-btn:hover { background: #fee2e2 !important; border-color: #fca5a5 !important; color: #b91c1c !important; }
        #createHwPanel .bt-file-row { align-items: center; background: #fff; border: 1px solid #dbe4ef; border-radius: 12px; display: grid; gap: 12px; grid-template-columns: minmax(0, 1fr) minmax(220px, 1fr) 36px; margin-bottom: 10px; padding: 10px 12px; }
        #createHwPanel .bt-file-picker { align-items: center; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; display: flex; min-height: 42px; min-width: 0; padding: 6px 10px; }
        #createHwPanel .bt-file-picker .center-form-file { width: 100%; }
        #createHwPanel .bt-file-row .form-control { margin: 0; min-width: 0; width: 100%; }
        #createHwPanel .bt-create-submit { background: var(--primary-color, #1E3A8A); border: 1px solid var(--primary-color, #1E3A8A); border-radius: 10px; color: #fff; font-size: 13px; font-weight: 700; margin-top: 8px; min-height: 44px; width: 100%; }
        #createHwPanel .bt-create-submit:hover { background: var(--primary-dark, #172554); border-color: var(--primary-dark, #172554); }

        @media (max-width: 640px) {
            #createHwPanel .bt-section-heading,
            #createHwPanel .bt-quiz-heading,
            #createHwPanel .bt-question-picker__meta { align-items: stretch; flex-direction: column; }
            #createHwPanel .bt-question-picker__bulk { align-items: stretch; flex-direction: column; }
            #createHwPanel .bt-question-picker__bulk-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            #createHwPanel .bt-question-picker__bulk-button { justify-content: center; width: 100%; }
            #createHwPanel .bt-section-add-btn { width: 100%; }
            #createHwPanel .bt-file-row,
            #createHwPanel .bt-question-picker__toolbar { grid-template-columns: minmax(0, 1fr); }
            #createHwPanel .bt-quiz-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            #createHwPanel .bt-question-picker__filters { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
            #createHwPanel .bt-question-result-row { align-items: stretch; flex-direction: column; }
            #createHwPanel .bt-question-row-actions { display: grid; grid-template-columns: 32px minmax(0, 1fr) minmax(0, 1fr); width: 100%; }
            #createHwPanel .bt-question-action--group,
            #createHwPanel .bt-question-action--choose { min-width: 0; width: 100%; }
            #createHwPanel .bt-selection-tabs { width: 100%; }
            #createHwPanel .bt-selection-tab { flex: 1; }
            .bt-homework-toast-host { align-items: stretch; left: 12px; right: 12px; top: 72px; width: auto; }
            .bt-homework-toast { width: auto; }
        }

        @media (max-width: 480px) {
            #createHwPanel .bt-quiz-actions,
            #createHwPanel .bt-question-picker__bulk-actions,
            #createHwPanel .bt-question-picker__filters { grid-template-columns: minmax(0, 1fr); width: 100%; }
            #createHwPanel .bt-quiz-action,
            #createHwPanel .bt-question-picker__filters .btn { width: 100%; }
            #createHwPanel .bt-question-row-actions { grid-template-columns: 32px minmax(0, 1fr); }
            #createHwPanel .bt-question-action--choose { grid-column: 1 / -1; }
        }

        #contentModal .wz-library-select {
            position: relative;
            z-index: 1;
        }

        #contentModal .wz-library-select.is-open {
            z-index: 100;
        }

        #contentModal .wz-library-select.is-open .center-form-select__menu {
            z-index: 100060;
        }

        #contentModal .pg-modal:has(.wz-library-select.is-open),
        #contentModal .pg-modal-body {
            overflow: visible;
        }

        .type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-bottom: 20px
        }

        .type-card {
            padding: 16px 10px;
            border-radius: 14px;
            border: 2px solid #e2e8f0;
            text-align: center;
            cursor: pointer;
            transition: all .2s cubic-bezier(.4, 0, .2, 1);
            font-size: 11px;
            font-weight: 700;
            background: #fff
        }

        .type-card:hover {
            border-color: var(--primary-light);
            background: rgba(var(--primary-rgb), 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), .1)
        }

        .type-card.selected {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.05), rgba(var(--primary-rgb), 0.1));
            color: var(--primary-dark);
            box-shadow: 0 4px 16px rgba(var(--primary-rgb), .2);
            transform: translateY(-2px)
        }

        .type-card .ico {
            font-size: 28px;
            display: block;
            margin-bottom: 6px
        }

        .cc-preview {
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 32px 24px;
            text-align: center;
            background: #f8fafc;
            transition: all .2s ease;
        }

        .cc-preview:hover {
            border-color: #2563eb;
            background: #f0f9ff;
        }

        .wz-subject-toolbar {
            display: grid;
            grid-template-columns: minmax(240px, 1fr) auto auto;
            align-items: end;
            gap: 10px;
        }

        .wz-subject-select {
            min-width: 0;
            z-index: 1;
        }

        .wz-subject-select.is-open {
            z-index: 100;
        }

        #step2 > .wz-card:first-child {
            position: relative;
            z-index: 4;
            overflow: visible;
        }

        .wz-subject-action {
            min-height: 42px;
            padding: 0 18px;
            justify-content: center;
            font-size: 12px;
            white-space: nowrap;
        }

        .wz-new-subject-card {
            display: none;
            margin-top: 14px;
            padding: 16px 20px;
            border: 1px solid rgba(var(--primary-rgb), .22);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), .04), rgba(var(--primary-rgb), .08));
        }

        .wz-new-subject-title {
            margin-bottom: 10px;
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 800;
        }

        .wz-new-subject-title i {
            margin-right: 6px;
            color: var(--primary-color);
        }

        .wz-new-subject-fields {
            display: grid;
            grid-template-columns: minmax(180px, 2fr) minmax(120px, 1fr) auto auto;
            align-items: end;
            gap: 10px;
        }

        .wz-new-subject-field label {
            display: block;
            margin-bottom: 6px;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .wz-new-subject-field label span {
            color: #dc2626;
        }

        .wz-new-subject-field .form-control {
            height: 36px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 14px;
            font-size: 13px;
        }

        .wz-new-subject-field .form-control:focus {
            border-color: #94a3b8 !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, .15) !important;
        }

        .wz-new-subject-fields .wz-subject-action {
            box-sizing: border-box;
            min-height: 36px;
            height: 36px;
            padding: 0 14px;
        }

        .wz-cert-template-field .center-form-select__menu,
        .wz-subject-select .center-form-select__menu {
            z-index: 80;
        }

        .wz-standalone-exams-card {
            position: relative;
            z-index: 3;
            overflow: visible;
        }

        .wz-standalone-exams-card .se-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .wz-standalone-exams-card .wz-standalone-exam-select {
            min-width: 0;
            z-index: 1;
        }

        .wz-standalone-exams-card .wz-standalone-exam-select.is-open {
            z-index: 100;
        }

        .wz-standalone-exams-card .wz-standalone-exam-select .center-form-select__menu {
            z-index: 101;
        }

        .wz-program-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 12px;
        }

        .wz-program-card-title .card-icon {
            flex: 0 0 36px;
        }

        .wz-program-card-title-content {
            display: flex;
            flex: 1;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 4px 8px;
            min-width: 0;
        }

        .wz-program-card-title-text {
            color: #0f172a;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.3;
        }

        .wz-program-card-title-meta,
        .wz-program-card-empty {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.45;
        }

        .wz-program-card-empty {
            margin: 0;
            font-style: italic;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #94a3b8;
            font-size: 13px;
            background: linear-gradient(135deg, rgba(250, 245, 255, .5), rgba(248, 250, 252, .5));
            border: 2px dashed #e2e8f0;
            border-radius: 16px;
            margin: 8px 0
        }

        .empty-state .emoji {
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
            opacity: .6
        }

        .source-btn {
            flex: 1;
            padding: 10px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: #fff;
            text-align: center;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: all .2s;
            color: #64748b
        }

        .source-btn.active {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.05), rgba(var(--primary-rgb), 0.1));
            border-color: var(--primary-color);
            color: var(--primary-dark)
        }

        .source-btn:hover {
            border-color: var(--primary-light)
        }

        .summary-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 0;
        }

        .summary-hero-banner {
            border-radius: 20px;
            padding: 24px 28px;
            margin-bottom: 24px;
        }

        .program-preview-overlay {
            z-index: 99999;
            padding: 20px;
            backdrop-filter: blur(4px);
        }

        .program-preview-dialog {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 960px;
            max-height: 90vh;
            overflow: hidden;
            border-radius: 20px;
        }

        .program-preview-head,
        .program-preview-footer {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 16px 24px;
            background: #f8fafc;
        }

        .pg-modal-head.program-preview-head h4 {
            min-width: 0;
            line-height: 1.3;
        }

        .program-preview-head .pg-modal-close {
            flex: 0 0 32px;
        }

        .program-preview-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 24px;
        }

        .program-preview-footer {
            border-top: 1px solid #e2e8f0;
        }

        .program-preview-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .summary-dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .summary-dashboard-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            transition: all .2s ease;
        }

        .summary-dashboard-card:hover {
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            border-color: #cbd5e1;
        }

        .summary-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .summary-card-header-title {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .wz-btn-edit-quick {
            background: #ffffff;
            color: var(--primary-color, #1E3A8A);
            border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.25);
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all .2s ease;
            box-shadow: 0 1px 3px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
        }

        .wz-btn-edit-quick:hover {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.06);
            border-color: var(--primary-color, #1E3A8A);
            color: var(--primary-dark, #172554);
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.15);
        }

        .summary-subject-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            transition: all .2s ease;
        }

        .summary-subject-item:hover {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .summary-comp-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #334155;
        }

        .summary-comp-badge.badge-video {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .summary-comp-badge.badge-exam {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .summary-comp-badge.badge-hw {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .summary-comp-badge.badge-doc {
            background: #faf5ff;
            border-color: #e9d5ff;
            color: #6b21a8;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(34, 197, 94, .15);
            font-size: 13px;
        }

        .summary-row:last-child {
            border: none;
        }

        .summary-label {
            color: #166534;
            font-weight: 600;
        }

        .summary-value {
            color: #15803d;
            font-weight: 800;
        }

        @media(max-width: 991.98px) {
            .wz-steps {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 12px !important;
                padding: 16px !important;
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 16px !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03) !important;
                margin-bottom: 24px !important;
                box-sizing: border-box !important;
            }

            .wz-steps .wz-line {
                display: none !important;
            }

            .wz-step {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                gap: 12px !important;
                background: #f8fafc !important;
                border: 1.5px solid #e2e8f0 !important;
                border-radius: 12px !important;
                padding: 12px 16px !important;
                min-height: 52px !important;
                width: 100% !important;
                box-sizing: border-box !important;
                transition: all .2s ease !important;
                transform: none !important;
            }

            .wz-step.active {
                background: #eff6ff !important;
                border-color: #3b82f6 !important;
                color: #1d4ed8 !important;
                box-shadow: 0 2px 8px rgba(59, 130, 246, 0.12) !important;
                transform: none !important;
            }

            .wz-step.done {
                background: #f0fdf4 !important;
                border-color: #86efac !important;
                color: #15803d !important;
                transform: none !important;
            }

            .wz-step .num {
                width: 32px !important;
                height: 32px !important;
                min-width: 32px !important;
                border-radius: 50% !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 12px !important;
                font-weight: 800 !important;
                flex-shrink: 0 !important;
                margin: 0 !important;
            }

            .wz-step > span:last-child {
                font-size: 13.5px !important;
                font-weight: 700 !important;
                line-height: 1.2 !important;
            }

            .wz-row,
            .wz-row-3 {
                grid-template-columns: 1fr !important;
            }

            .type-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            #step2 .wz-card div[style*="display:flex"] {
                flex-direction: column;
                align-items: stretch !important;
            }

            #hocphanSelect {
                width: 100% !important;
                min-width: 100% !important;
            }

            #step2 button.wz-btn {
                width: 100% !important;
                justify-content: center !important;
            }

            #step2 .subj-head button.wz-btn {
                width: auto !important;
            }

            #newSubjectForm > div[style*="display:flex"] {
                flex-direction: column;
                align-items: stretch !important;
            }

            #newSubjectForm div[style*="flex"] {
                width: 100% !important;
            }

            #step2 .wz-subject-toolbar button.wz-btn,
            #step2 .wz-new-subject-fields button.wz-btn {
                width: 100% !important;
            }

            .wz-standalone-exams-card .se-row {
                grid-template-columns: 1fr;
            }

            #step2 .wz-standalone-exams-card .se-row button.wz-btn {
                width: 100% !important;
            }

            #step2 .wz-components-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            #step2 .wz-comp-box {
                min-width: 0;
                padding: 16px;
            }

            #step2 .wz-comp-box .center-form-select {
                min-width: 0;
                width: 100%;
            }

            #step2 .wz-comp-box-actions {
                flex-direction: column;
                align-items: stretch;
            }

            #step2 .wz-comp-box-actions .wz-btn {
                width: 100% !important;
                min-height: 38px !important;
                height: 38px !important;
                padding: 0 10px !important;
                display: inline-flex !important;
                white-space: normal;
            }

            .wz-program-card-title {
                align-items: flex-start;
                gap: 9px;
            }

            .wz-program-card-title .card-icon {
                flex-basis: 34px;
                width: 34px;
                height: 34px;
            }

            .wz-program-card-title-content {
                display: block;
                padding-top: 1px;
            }

            .wz-program-card-title-text,
            .wz-program-card-title-meta {
                display: block;
            }

            .wz-program-card-title-meta {
                margin-top: 3px;
            }

            .subj-card {
                padding: 14px 16px !important;
            }

            .lesson-head {
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            .subj-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 10px;
            }

            .subj-actions {
                width: 100%;
                justify-content: space-between;
            }

            .lesson-item {
                padding: 10px 12px !important;
            }

            .lesson-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 8px;
            }

            .lesson-actions {
                width: 100%;
                justify-content: flex-end;
            }

            /* Icon-only actions in lesson-head must NOT stretch full-width */
            .lesson-head .lesson-actions {
                width: auto !important;
            }

            .item-card {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 8px;
            }

            .item-actions {
                width: 100%;
                justify-content: flex-end;
            }

            /* Responsive cnt-item: Title gets full width on mobile, actions wrap to bottom row */
            .cnt-item {
                flex-wrap: wrap !important;
                align-items: center !important;
                gap: 8px 10px !important;
                padding: 10px 12px !important;
            }

            .cnt-info {
                flex: 1 1 0% !important;
                min-width: 0 !important;
                font-size: 13px !important;
                line-height: 1.35 !important;
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
            }

            .cnt-actions {
                flex: 1 1 100% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 8px !important;
                margin-top: 4px !important;
                padding-top: 8px !important;
                border-top: 1px dashed #e2e8f0 !important;
            }

            .cnt-actions .cnt-meta {
                margin-right: auto;
            }

            .wz-nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                width: 100%;
            }

            @media (max-width: 576px) {
                .wz-nav {
                    flex-direction: column-reverse !important;
                    align-items: stretch !important;
                    gap: 10px !important;
                }

                .wz-nav button.wz-btn,
                .wz-nav a.wz-btn,
                .wz-nav #btnStep1NextWrapper,
                .wz-nav #btnStep1NextWrapper button {
                    width: 100% !important;
                    display: flex !important;
                    justify-content: center !important;
                    align-items: center !important;
                    text-align: center !important;
                    box-sizing: border-box !important;
                }
            }
        }

        .pt-upload-container {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        @media (max-width: 576px) {
            .pt-upload-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .wz-card {
                padding: 16px !important;
            }
        }

        @media(max-width: 991.98px) {
            .program-create-page {
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 100% !important;
                margin: 0 !important;
            }
            .program-create-shell {
                padding: 0 8px;
                max-width: 100% !important;
                width: 100% !important;
                box-sizing: border-box;
            }
            .program-create-page .wz-card,
            .program-create-page .wz-steps {
                margin-left: 0;
                margin-right: 0;
                box-sizing: border-box;
            }
        }

        @media(max-width: 767.98px) {
            .summary-dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .program-preview-footer-close {
                display: none;
            }

            .program-preview-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
            }

            .program-preview-actions .wz-btn {
                width: 100%;
                justify-content: center;
            }

            .wz-steps {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 6px;
                padding: 12px 14px;
                overflow-x: auto;
            }

            .wz-step {
                flex: 0 0 auto;
                font-size: 12px;
            }

            .wz-steps .wz-line {
                flex: 1 1 14px;
                min-width: 10px;
                max-width: 40px;
                margin: 0 4px;
            }

            .wz-subject-toolbar,
            .wz-new-subject-fields {
                grid-template-columns: 1fr;
            }

            .subj-head {
                flex-wrap: wrap;
                gap: 10px;
                padding: 12px 16px
            }

            .subj-head h5 {
                font-size: 14px;
                white-space: normal;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical
            }

            #contentModal .pg-modal {
                width: calc(100vw - 16px) !important;
                max-width: calc(100vw - 16px) !important;
                margin: 8px auto !important;
                max-height: 92vh !important;
                display: flex !important;
                flex-direction: column !important;
            }

            #contentModal .pg-modal-body {
                padding: 16px !important;
                flex: 1 1 auto !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                min-height: 0 !important;
            }

            #contentModal .type-grid {
                grid-template-columns: 1fr !important;
                gap: 8px !important;
            }

            #contentModal div[style*="display:flex;gap:10px"] {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            #contentModal #modalFooterActions {
                flex-direction: column !important;
                gap: 8px !important;
            }

            #contentModal #modalFooterActions .wz-btn {
                width: 100% !important;
                justify-content: center !important;
            }

            #contentModal #libraryPanel .center-form-select__menu,
            #contentModal #libraryPanel [id*="library"] {
                max-width: 100% !important;
            }

            #contentModal .wz-library-select {
                position: relative !important;
            }

            #contentModal .wz-library-select .center-form-select__menu {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
                max-height: min(40vh, 280px) !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch;
            }

            #contentModal .center-form-select__option {
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                max-width: 100% !important;
                font-size: 12px !important;
            }

            #contentModal .pg-modal-head h4 {
                font-size: 15px !important;
            }
        }

        @media (max-width: 576px) {
            .program-preview-overlay {
                padding: 8px;
            }

            .program-preview-dialog {
                max-height: calc(100dvh - 16px);
                border-radius: 16px;
            }

            .program-preview-head {
                padding: 12px 16px;
            }

            .pg-modal-head.program-preview-head h4 {
                font-size: 15px;
            }

            .program-preview-body {
                padding: 14px;
            }

            .program-preview-footer {
                padding: 12px 14px;
            }

            .program-preview-actions {
                grid-template-columns: minmax(0, 1fr);
                gap: 8px;
            }

            .summary-hero-banner {
                padding: 16px;
                margin-bottom: 14px;
            }

            .summary-dashboard-card {
                padding: 14px;
            }
        }

        @media(min-width: 768px) and (max-width: 991.98px) {
            #contentModal .type-grid {
                grid-template-columns: repeat(3, 1fr) !important;
            }

            #contentModal .wz-library-select.is-open-up .center-form-select__menu {
                top: calc(100% + 6px) !important;
                bottom: auto !important;
            }

            #contentModal .wz-library-select .center-form-select__menu {
                max-height: min(32vh, 220px) !important;
            }
        }

        .faq-modal-overlay { align-items: center !important; background: rgba(15, 23, 42, .55) !important; display: none; inset: 0 !important; justify-content: center !important; margin: 0 !important; padding: 20px !important; position: fixed !important; z-index: 10010 !important; }
        .faq-modal-overlay.is-visible,
        .faq-modal-overlay.show { display: flex !important; align-items: center !important; justify-content: center !important; }
        .faq-modal { background: #fff; border: 1px solid rgba(var(--primary-rgb), 0.1); border-radius: 18px !important; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24); max-width: 500px; overflow: hidden; width: 90%; max-height: min(740px, calc(100vh - 40px)); overflow: auto; margin: auto !important; }
        .faq-modal-header { align-items: center; background: #fff; border-bottom: 1px solid #e9eef5; border-top-left-radius: 18px !important; border-top-right-radius: 18px !important; display: flex; justify-content: space-between; padding: 18px 22px; }
        .faq-modal-title { color: #1e293b; font-size: 19px; font-weight: 800; margin: 0; display: inline-flex; align-items: center; gap: 8px; }
        .faq-modal-title i { align-items: center; background: rgba(var(--primary-rgb), 0.1); border-radius: 8px; color: var(--primary-color, #1E3A8A); display: inline-flex; font-size: 14px; height: 30px; justify-content: center; width: 30px; }
        .faq-modal-close { align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; color: #64748b; cursor: pointer; display: inline-flex; font-size: 20px; height: 32px; justify-content: center; transition: all 0.2s ease; width: 32px; }
        .faq-modal-close:hover { background: rgba(var(--primary-rgb), 0.08); color: var(--primary-color); }
        #currLibraryModal .faq-form-submit { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 42px !important; padding: 0 16px !important; font-size: 13px !important; }
        #currLibraryModal .faq-form-submit i { line-height: 1; }
        #currLibraryModal .faq-modal-cancel { height: 42px !important; }
        .faq-modal:has(.center-form-select.is-open) { overflow: visible !important; }
        .faq-modal .center-form-select__menu { z-index: 102; max-height: 260px; }
        .faq-form { background: #fff; padding: 22px; overflow: visible; border-bottom-left-radius: 18px !important; border-bottom-right-radius: 18px !important; }
        .wz-cert-template-field .center-form-select__button span { white-space: nowrap !important; overflow: hidden !important; text-overflow: ellipsis !important; }
        .faq-form-group { margin-bottom: 16px; }
        .faq-form-group label { color: #475569; display: block; font-size: 12px; font-weight: 700; letter-spacing: 0.2px; margin-bottom: 7px; }
        .faq-form-control { background: #fff; border: 1px solid #dbe3ee; border-radius: 10px; box-shadow: none; color: #1e293b; font-size: 14px; min-height: 42px; padding: 10px 13px; transition: border-color 0.2s ease, box-shadow 0.2s ease; width: 100%; }
        .faq-form-control:focus { background: #fff; border-color: #94a3b8 !important; box-shadow: 0 0 0 3px rgba(148, 163, 184, .15) !important; outline: 0; }
        .faq-modal-actions { border-top: 1px solid #e2e8f0; display: flex; gap: 12px; justify-content: flex-end; align-items: center; margin-top: 22px; padding-top: 18px; }
        .faq-modal-cancel { background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 10px !important; color: #475569 !important; align-items: center !important; display: inline-flex !important; font-size: 14px !important; font-weight: 600 !important; height: 42px !important; justify-content: center !important; padding: 0 20px !important; cursor: pointer !important; transition: all .2s ease !important; box-shadow: none !important; }
        .faq-modal-cancel:hover { background: #f8fafc !important; border-color: #94a3b8 !important; color: #0f172a !important; }
        .faq-form-submit { background: var(--primary-color, #1E3A8A) !important; border: 1px solid var(--primary-color, #1E3A8A) !important; border-radius: 10px !important; box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25) !important; color: #fff !important; cursor: pointer !important; font-size: 14px !important; font-weight: 600 !important; height: 42px !important; padding: 0 20px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; transition: all .2s ease !important; }
        .faq-form-submit:hover { background: var(--primary-dark, #172554) !important; border-color: var(--primary-dark, #172554) !important; box-shadow: 0 6px 16px rgba(87, 16, 16, 0.3) !important; }

        @media (max-width: 767.98px) {
            #examConfigModal {
                padding: 12px !important;
            }

            #examConfigModal .faq-modal {
                display: flex;
                flex-direction: column;
                width: 100% !important;
                max-width: 440px !important;
                max-height: calc(100vh - 24px);
                overflow: hidden;
            }

            #examConfigModal .faq-modal-header {
                flex-shrink: 0;
                padding: 14px 16px;
            }

            #examConfigModal .faq-modal-title {
                font-size: 16px;
                line-height: 1.25;
            }

            #examConfigModal .faq-modal-title i {
                flex: 0 0 28px;
                height: 28px;
                width: 28px;
            }

            #examConfigModal .faq-form {
                flex: 1 1 auto;
                min-height: 0;
                overflow-y: auto;
                padding: 16px;
            }

            #examConfigModal .faq-form-group {
                margin-bottom: 12px;
            }

            #examConfigModal .faq-form-control,
            #examConfigModal .center-form-select__button {
                min-height: 40px;
            }

            #examConfigModal .faq-modal-actions {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 8px;
                margin-top: 16px;
                padding-top: 14px;
            }

            #examConfigModal .faq-modal-actions button {
                min-width: 0;
                padding: 0 10px !important;
            }
        }
        .faq-form-submit i { font-size: 14px !important; line-height: 1 !important; }

        .wz-components-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 16px;
        }

        .wz-comp-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all .2s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .wz-comp-box:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
        }

        .wz-comp-box-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .wz-comp-box-sub {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .wz-comp-box-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: auto;
        }

        .wz-comp-box-actions {
            display: flex;
            gap: 8px;
            width: 100%;
        }

        .wz-comp-box-actions .wz-btn,
        .wz-comp-box-body .wz-btn {
            font-size: 12px;
            font-weight: 600;
            padding: 0 10px;
            height: 38px;
            border-radius: 10px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            box-shadow: none !important;
            border-width: 1px;
            box-sizing: border-box;
        }

        .wz-comp-box-actions .wz-btn-primary,
        .wz-comp-box-body .wz-btn-primary {
            background: var(--primary-color, #1E3A8A) !important;
            border-color: var(--primary-color, #1E3A8A) !important;
            color: #ffffff !important;
        }

        .wz-comp-box-actions .wz-btn-primary:hover,
        .wz-comp-box-body .wz-btn-primary:hover {
            background: var(--primary-dark, #172554) !important;
            border-color: var(--primary-dark, #172554) !important;
            color: #ffffff !important;
        }

        .wz-comp-box-actions .wz-btn-outline {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #475569 !important;
        }

        .wz-comp-box-actions .wz-btn-outline:hover {
            background: #f8fafc !important;
            border-color: #94a3b8 !important;
            color: #0f172a !important;
        }

        .wz-btn-full {
            width: 100%;
            justify-content: center;
        }

        .pg-modal-close-btn {
            background: rgba(255, 255, 255, .2);
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .15s ease;
        }

        .pg-modal-close-btn:hover {
            background: rgba(255, 255, 255, .3);
        }

        @media (max-width: 991px) {
            .wz-components-grid {
                grid-template-columns: 1fr;
            }
        }
        .program-revision-mode { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:14px 16px; margin:16px 0; border:1px solid #e2e8f0; border-radius:14px; background:#fff; box-shadow:0 3px 12px rgba(15,23,42,.04); }
        .program-revision-mode__label { font-size:13px; color:#475569; }
        .program-revision-mode__label strong { display:block; color:#0f172a; font-size:14px; }
        .program-revision-mode__switch { display:inline-flex; padding:4px; gap:4px; background:#f1f5f9; border-radius:10px; }
        .program-revision-mode__btn { border:0; border-radius:8px; padding:8px 12px; background:transparent; color:#64748b; font-weight:700; cursor:pointer; }
        .program-revision-mode__btn.is-active { background:#fff; color:var(--primary-color,#1E3A8A); box-shadow:0 2px 8px rgba(15,23,42,.1); }
        .program-official-preview { display:none; background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; min-height:680px; }
        .program-official-preview iframe { display:block; width:100%; min-height:680px; border:0; }
        .program-official-empty { min-height:360px; padding:40px 24px; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; }
        .program-official-empty__icon { width:56px; height:56px; display:flex; align-items:center; justify-content:center; border-radius:16px; background:#fff7ed; color:#c2410c; font-size:24px; margin-bottom:16px; }
        .program-official-empty h3 { margin:0 0 8px; color:#0f172a; font-size:18px; font-weight:800; }
        .program-official-empty p { max-width:520px; margin:0; color:#64748b; font-size:14px; line-height:1.6; }
        .program-official-empty strong { color:#9a3412; }
        @media (max-width: 640px) { .program-revision-mode { align-items:stretch; flex-direction:column; } .program-revision-mode__switch { width:100%; } .program-revision-mode__btn { flex:1; } }
        #program-completion-config .center-form-select__button{padding-right:22px !important}
        #program-completion-config .center-form-select__button span{margin-right:14px}
        #program-completion-config .completion-config-summary{margin-top:12px;border:1px solid #dbe3ee;border-radius:12px;background:#fff;overflow:hidden}
        #program-completion-config .completion-config-summary-heading{display:flex;align-items:center;gap:9px;padding:12px 16px;border-bottom:1px solid #e8edf4;background:#f8fafc;color:#334155;font-size:13px;font-weight:700}
        #program-completion-config .completion-config-summary-heading span{display:grid;place-items:center;width:23px;height:23px;border-radius:7px;background:#f4e9e9;color:#8b1e1e;font-size:13px}
        #program-completion-config .completion-config-edit{margin-left:auto;min-height:32px;padding:0 11px;border-width:1px;border-radius:8px;font-size:12px}
        #program-completion-config .completion-config-preview{list-style:none;margin:0;padding:4px 16px;color:#334155}
        #program-completion-config .completion-config-preview li{display:flex;align-items:flex-start;gap:10px;padding:10px 0;font-size:13px;line-height:1.5}
        #program-completion-config .completion-config-preview li+li{border-top:1px solid #edf1f5}
        #program-completion-config .completion-config-preview li::before{content:'✓';display:grid;place-items:center;flex:0 0 19px;width:19px;height:19px;margin-top:1px;border-radius:50%;background:#eff6f2;color:#3b8060;font-size:12px;font-weight:700}
        .completion-config-dialog{width:min(620px,calc(100% - 32px));max-height:min(85vh,760px);padding:0;border:0;border-radius:16px;color:#334155;box-shadow:0 24px 60px rgba(15,23,42,.25)}
        .completion-config-dialog::backdrop{background:rgba(15,23,42,.45)}
        .completion-config-dialog form{display:flex;flex-direction:column;max-height:min(85vh,760px)}
        .completion-config-dialog header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:20px 24px;border-bottom:1px solid #e2e8f0;flex-shrink:0}
        .completion-config-dialog h3{margin:0;font-size:18px;font-weight:700;color:#0f172a}
        .completion-config-dialog .completion-config-close{display:grid;place-items:center;width:34px;height:34px;padding:0;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#64748b;font-size:20px;cursor:pointer;flex-shrink:0}
        .completion-config-dialog .completion-config-close:hover{background:#f8fafc;color:#334155}
        .completion-config-dialog .completion-config-body{padding:20px 24px;overflow-y:auto}
        .completion-config-dialog label{display:block;margin:0 0 7px;font-weight:600;font-size:13px;color:#334155}
        .completion-config-dialog .completion-config-name{margin-bottom:18px}
        .completion-config-dialog .completion-config-fields{padding:17px 18px;border:1px solid #dbe3ee;border-radius:14px;background:#f8fafc}
        .completion-config-dialog .completion-config-fields-title{display:block;margin-bottom:4px;color:#0f172a;font-size:14px;font-weight:700}
        .completion-config-dialog .completion-config-fields-intro{margin:0 0 15px;font-size:12px;color:#64748b;line-height:1.5}
        .completion-config-dialog .completion-config-rule-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
        .completion-config-dialog .completion-config-rule{padding:12px;border:1px solid #dbe3ee;border-radius:10px;background:#fff}
        .completion-config-dialog .completion-config-rule.is-enabled{border-color:#caa3a3;background:#fffbfb}
        .completion-config-dialog .completion-config-rule-toggle{display:flex;align-items:center;gap:9px;min-height:26px;margin:0 0 10px;font-size:13px;cursor:pointer}
        .completion-config-dialog .completion-config-rule-toggle input{width:17px;height:17px;margin:0;accent-color:#8b1e1e;flex-shrink:0}
        .completion-config-dialog .completion-config-rule-toggle span{line-height:1.3}
        .completion-config-dialog .completion-config-number{position:relative}
        .completion-config-dialog .completion-config-number input{padding-right:35px !important;background:#fff !important}
        .completion-config-dialog .completion-config-number input:disabled{background:#f3f5f9 !important;color:#94a3b8}
        .completion-config-dialog .completion-config-number span{position:absolute;right:13px;top:50%;transform:translateY(-50%);color:#64748b;font-weight:700;pointer-events:none}
        .completion-config-dialog .completion-config-help{font-size:12px;color:#64748b;line-height:1.6;margin:13px 0 0}
        .completion-config-dialog footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 24px;border-top:1px solid #e2e8f0;flex-shrink:0;background:#fff;margin:0 !important;margin-left:0 !important}
        @media(max-width:480px){.completion-config-dialog .completion-config-rule-grid{grid-template-columns:1fr}.completion-config-dialog .completion-config-body{padding:18px}}

        .program-line-dialog {
            width: min(440px, calc(100% - 32px));
            padding: 0;
            border: 0;
            border-radius: 16px;
            background: #ffffff !important;
            box-shadow: 0 24px 60px rgba(15, 23, 42, .25);
            color: #334155;
            overflow: hidden;
        }
        .program-line-dialog::backdrop {
            background: rgba(15, 23, 42, .45);
            backdrop-filter: blur(4px);
        }
        .program-line-dialog form {
            display: flex;
            flex-direction: column;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            width: 100%;
        }
        .program-line-dialog header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 24px 16px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff !important;
            margin: 0 !important;
        }
        .program-line-dialog h4 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }
        .program-line-dialog .program-line-close {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #94a3b8;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            border-radius: 8px;
            margin: 0 !important;
            transition: all .15s;
        }
        .program-line-dialog .program-line-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .program-line-dialog .program-line-body {
            padding: 20px 24px 22px;
            background: #ffffff !important;
            margin: 0 !important;
        }
        .program-line-dialog .program-line-form-group {
            margin-bottom: 0;
        }
        .program-line-dialog label {
            display: block;
            margin: 0 0 8px;
            font-weight: 600;
            font-size: 13px;
            color: #334155;
        }
        .program-line-dialog .required-star {
            color: #ef4444;
        }
        .program-line-dialog input.form-control {
            width: 100%;
            height: 42px;
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            background: #ffffff !important;
            box-sizing: border-box;
            margin: 0 !important;
            transition: border-color .15s, box-shadow .15s;
        }
        .program-line-dialog input.form-control:focus {
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
            outline: 0;
        }
        .program-line-dialog .program-line-status {
            font-size: 12px;
            display: none;
            margin-top: 8px;
            line-height: 1.4;
        }
        .program-line-dialog .program-line-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px 20px;
            border-top: 1px solid #f1f5f9;
            background: #ffffff !important;
            width: 100% !important;
            margin: 0 !important;
            margin-left: 0 !important;
            box-sizing: border-box !important;
        }
        .program-line-dialog .btn-cancel {
            min-height: 38px;
            padding: 8px 20px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff !important;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            margin: 0 !important;
            transition: all .15s;
        }
        .program-line-dialog .btn-cancel:hover {
            background: #f8fafc !important;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .program-line-dialog .btn-submit {
            min-height: 38px;
            padding: 8px 22px;
            border-radius: 10px;
            border: 0;
            background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            margin: 0 !important;
            box-shadow: 0 2px 6px rgba(30, 58, 138, 0.25);
            transition: all .15s;
        }
        .program-line-dialog .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.35);
        }
        .program-line-dialog .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
    </style>
