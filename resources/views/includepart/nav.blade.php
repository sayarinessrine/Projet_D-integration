
 <html>
  <head>

  </head>
  <body>
 <section class="border d-flex flex-column">
<nav class="navbar navbar-expand-lg bg-body-tertiary rounded shadow-sm border ">
   
   
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav">
        <li class="nav-item active">
            <a class="navbar-brand" href="{{route('publications')}}">Accueil</a>
        </li>
        {{-- @guest --}}
            
        @auth
          <li class="nav-item">
          <a class="navbar-brand" href="#">{{auth()->user()->name}}</a>
          </li>
        
          <li class="nav-item">
          
            
            <a class="navbar-brand" href="{{route('login.logout')}}">Deconnection</a>
         
           
          </li>   
        @else
          <li class="nav-item"> 
            <a class="navbar-brand" href="{{route('login.show')}}">Connection</a>
            </li>
            <li class="nav-item">
              <a class="navbar-brand" href="{{route('users.register')}}">Inscription</a>
            </li>
          </li> 
        {{-- @endguest   --}}
        @endauth
        <li class="nav-item"> 
          <a class="navbar-brand" href="">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="23" fill="currentColor" class="bi bi-messenger" viewBox="0 0 16 16">
          <path d="M0 7.76C0 3.301 3.493 0 8 0s8 3.301 8 7.76-3.493 7.76-8 7.76c-.81 0-1.586-.107-2.316-.307a.64.64 0 0 0-.427.03l-1.588.702a.64.64 0 0 1-.898-.566l-.044-1.423a.64.64 0 0 0-.215-.456C.956 12.108 0 10.092 0 7.76m5.546-1.459-2.35 3.728c-.225.358.214.761.551.506l2.525-1.916a.48.48 0 0 1 .578-.002l1.869 1.402a1.2 1.2 0 0 0 1.735-.32l2.35-3.728c.226-.358-.214-.761-.551-.506L9.728 7.381a.48.48 0 0 1-.578.002L7.281 5.98a1.2 1.2 0 0 0-1.735.32z"/>
        </svg></a>
      </li>
    </ul>
    </div>
  
  </nav>
</section> 

</body>
 </html>