<nav>
    <strong style="color:#fff">Admin</strong>
    <a href="{{ route('admin.dashboard') }}">Live Orders</a>
    <a href="{{ route('admin.menu') }}">Menu</a>
    <a href="{{ route('admin.tables') }}">Tables & QR</a>
    <a href="{{ route('admin.feedback') }}">Feedback</a>
    <form method="POST" action="{{ route('admin.logout') }}" style="margin-left:auto">@csrf<button>Logout</button></form>
</nav>
