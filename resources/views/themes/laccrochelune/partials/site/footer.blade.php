<!-- Footer -->
  <!-- Footer Links -->
  <div class="container-fluid text-center text-md-left footer-links pt-md-3">

    <!-- Grid row -->
    <div class="row justify-content-center">

      <!-- Grid column -->
      <div class="col-md-4 mt-md-0 mt-3">

        <!-- Content -->
        <p class="footer-title h5">L'accroche Lune</p>
        <p class="footer-content">Ce site rassemble toutes les chansons du projet musical L'accroche Lune. Vous pouvez les retrouver en écoute gratuite ici. Ces chansons sont également disponible à la vente sur le site Bandcamp.
        </p>
        </p>

        <p>
          <a href="https://www.facebook.com/laccrochelune" target="_blank" title="Facebook" class="icon-link me-2"><i class="fa fa-facebook" aria-hidden="true"></i></a>
          <a href="https://laccrochelune.bandcamp.com/" target="_blank" title="Bandcamp" class="icon-link me-2"><i class="fa fa-bandcamp" aria-hidden="true"></i></a>
          <a href="https://www.instagram.com/laccrochelune" target="_blank" title="Instagram" class="icon-link"><i class="fa fa-instagram" aria-hidden="true"></i></a>
        </p>
      </div>
      <!-- Grid column -->

      <hr class="clearfix w-100 d-md-none">

      <!-- Grid column -->
      <div class="col-md-2 mb-md-0 mb-3">

        <!-- Links -->
        <p class="font-weight-bold h6">Menu</p>

        <ul class="list-unstyled footer-menu">
            @foreach ($page['menu']->getMenuItems() as $item)
                <li>
                    <a class="footer-menu-item" href="{{ url($item->url) }}">{{ $item->title }}</a>
                </li>
            @endforeach
                <li>
                    <a class="footer-menu-item" href="{{ url('/newsletter') }}">S'abonner à la newsletter</a>
                </li>
        </ul>

      </div>
      <!-- Grid column -->

      <!-- Grid column -->
      <div class="col-md-2 mb-md-0 mb-3">

        <!-- Links -->
        <p class="font-weight-bold h6">Chansons</p>

        <ul class="list-unstyled footer-menu">
          <li>
            <a class="footer-menu-item" href="{{ url('/').'/chansons/18/meme-a-paris' }}">Même à Paris</a>
          </li>
          <li>
            <a class="footer-menu-item" href="{{ url('/').'/chansons/19/mourir-avant-de-mourir' }}">Mourir avant de mourir</a>
          </li>
          <li>
            <a class="footer-menu-item" href="{{ url('/').'/chansons/7/les-choses-qui-tappartiennent' }}">Les choses qui t'appartiennent</a>
          </li>
          <li>
            <a class="footer-menu-item" href="{{ url('/').'/chansons/17/les-pheromones' }}">Les phéromones</a>
          </li>
          <li>
            <a class="footer-menu-item" href="{{ url('/').'/chansons/33/leternite' }}">L'éternité</a>
          </li>
        </ul>

      </div>
      <!-- Grid column -->

    </div>
    <!-- Grid row -->

  </div>
  <!-- Footer Links -->

  <!-- Copyright -->
  <div class="footer-copyright text-center py-3">© @php echo date('Y'); @endphp Copyright:
      <a href="https://laccrochelune.fr/">L'accroche Lune</a>
        <span style="display: block;" class="footer-content mt-2">Site créé par <a href="https://codalia.fr" target="_blank">Codalia</a></span>
  </div>
  <!-- Copyright -->

<!-- Footer -->
