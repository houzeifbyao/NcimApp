<div class="left-side-bar"><br>
    <div class="brand-logo">
        <a href="{{route('dashboard')}}">
            <img src="../uploads/sites/18/2023/10/logoncim.png" alt="" class="dark-logo">
            <img src="../uploads/sites/18/2023/10/logoncim.png" alt="" class="light-logo">
        </a>
        <div class="close-sidebar" data-toggle="left-sidebar-close">
            <i class="ion-close-round"></i>
        </div>
    </div><br><br>
    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">
                <li>
                    <a href="{{route('dashboard')}}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-house-1"></span><span class="mtext">Tableau de bord</span>
                    </a>
                </li>
                {{--  <li>
                    <a href="{{route('voir-newsletter')}}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-invoice"></span><span class="mtext">Newsletters</span>
                    </a>
                </li>  --}}
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-copy"></span><span class="mtext">Formations</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="{{route('sendannonce')}}">Publier une formation</a></li>
                        <li><a href="{{route('listannonce')}}">Voir nos formations</a></li>
                    </ul>
                </li>
                {{-- <li>
                    <a href="chat.html" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-chat3"></span><span class="mtext">Boite de réception</span>
                    </a>
                </li> --}}
                {{-- <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon dw dw-right-arrow1"></span><span class="mtext">Compte</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="reset-password.html">Réinitialiser le mot de passe</a></li>
                    </ul>
                </li> --}}
            </ul>
        </div>
    </div>
</div>
