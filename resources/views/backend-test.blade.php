<!DOCTYPE html>
<html>
<head>
    <title>Backend Verification</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        .header h1 { 
            color: #667eea; 
            font-size: 36px; 
            margin-bottom: 10px;
        }
        .status { 
            display: inline-block;
            padding: 8px 20px; 
            border-radius: 20px; 
            font-weight: bold; 
            font-size: 14px;
        }
        .status.success { background: #10b981; color: white; }
        .status.error { background: #ef4444; color: white; }
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); 
            gap: 20px; 
        }
        .card { 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card h2 { 
            color: #667eea; 
            margin-bottom: 20px; 
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .check-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 12px; 
            margin: 8px 0; 
            background: #f9fafb; 
            border-radius: 8px;
            border-left: 4px solid transparent;
        }
        .check-item.pass { border-left-color: #10b981; }
        .check-item.fail { border-left-color: #ef4444; }
        .check-label { 
            font-weight: 500; 
            color: #374151;
            flex: 1;
        }
        .check-value { 
            font-weight: bold; 
            font-size: 18px;
        }
        .pass .check-value { color: #10b981; }
        .fail .check-value { color: #ef4444; }
        .badge { 
            display: inline-block;
            padding: 4px 12px; 
            background: #e0e7ff; 
            color: #667eea; 
            border-radius: 12px; 
            font-size: 12px; 
            font-weight: 600;
            margin: 4px;
        }
        .error-box {
            background: #fee2e2;
            border: 2px solid #ef4444;
            padding: 20px;
            border-radius: 8px;
            color: #991b1b;
        }
        .emoji { font-size: 24px; }
        .summary {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .summary-item {
            flex: 1;
            min-width: 150px;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            text-align: center;
        }
        .summary-item .number {
            font-size: 32px;
            font-weight: bold;
            display: block;
        }
        .summary-item .label {
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Backend Verification Dashboard</h1>
            <span class="status {{ $status }}">
                {{ strtoupper($status) }}
            </span>
        </div>

        @if($status === 'error')
            <div class="card">
                <div class="error-box">
                    <h3>❌ Error Detected</h3>
                    <p>{{ $error }}</p>
                </div>
            </div>
        @else
            <div class="grid">
                <!-- Database Connection -->
                <div class="card">
                    <h2><span class="emoji">💾</span> Database</h2>
                    <div class="check-item {{ $database['connected'] ? 'pass' : 'fail' }}">
                        <span class="check-label">Connection</span>
                        <span class="check-value">{{ $database['connected'] ? '✓' : '✗' }}</span>
                    </div>
                    <div class="check-item pass">
                        <span class="check-label">Database Name</span>
                        <span class="check-value" style="font-size: 14px;">{{ $database['name'] }}</span>
                    </div>
                </div>

                <!-- Models -->
                <div class="card">
                    <h2><span class="emoji">📦</span> Models</h2>
                    @foreach($models as $model => $exists)
                        <div class="check-item {{ $exists ? 'pass' : 'fail' }}">
                            <span class="check-label">{{ $model }}</span>
                            <span class="check-value">{{ $exists ? '✓' : '✗' }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Data Count -->
                <div class="card">
                    <h2><span class="emoji">📊</span> Data Records</h2>
                    @foreach($data as $table => $count)
                        <div class="check-item {{ $count > 0 ? 'pass' : 'fail' }}">
                            <span class="check-label">{{ ucfirst($table) }}</span>
                            <span class="check-value">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Relationships -->
                <div class="card">
                    <h2><span class="emoji">🔗</span> Relationships</h2>
                    @foreach($relationships as $relation => $exists)
                        <div class="check-item {{ $exists ? 'pass' : 'fail' }}">
                            <span class="check-label">{{ $relation }}</span>
                            <span class="check-value">{{ $exists ? '✓' : '✗' }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Admin User -->
                <div class="card">
                    <h2><span class="emoji">👤</span> Admin User</h2>
                    <div class="check-item {{ $admin['exists'] ? 'pass' : 'fail' }}">
                        <span class="check-label">Admin Exists</span>
                        <span class="check-value">{{ $admin['exists'] ? '✓' : '✗' }}</span>
                    </div>
                    @if($admin['exists'])
                        <div class="check-item pass">
                            <span class="check-label">Name</span>
                            <span class="check-value" style="font-size: 14px;">{{ $admin['name'] }}</span>
                        </div>
                        <div class="check-item pass">
                            <span class="check-label">Email</span>
                            <span class="check-value" style="font-size: 14px;">{{ $admin['email'] }}</span>
                        </div>
                        <div class="check-item {{ $admin['isAdmin'] ? 'pass' : 'fail' }}">
                            <span class="check-label">isAdmin() Method</span>
                            <span class="check-value">{{ $admin['isAdmin'] ? '✓' : '✗' }}</span>
                        </div>
                    @endif
                </div>

                <!-- Categories -->
                <div class="card">
                    <h2><span class="emoji">📁</span> Categories</h2>
                    <div style="margin-top: 10px;">
                        @foreach($categories_list as $category)
                            <span class="badge">{{ $category }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="card" style="margin-top: 20px;">
                <h2><span class="emoji">📈</span> Summary</h2>
                <div class="summary">
                    <div class="summary-item">
                        <span class="number">{{ $data['users'] }}</span>
                        <span class="label">Total Users</span>
                    </div>
                    <div class="summary-item">
                        <span class="number">{{ $data['categories'] }}</span>
                        <span class="label">Categories</span>
                    </div>
                    <div class="summary-item">
                        <span class="number">{{ $data['events'] }}</span>
                        <span class="label">Events</span>
                    </div>
                    <div class="summary-item">
                        <span class="number">{{ $data['registrations'] }}</span>
                        <span class="label">Registrations</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
