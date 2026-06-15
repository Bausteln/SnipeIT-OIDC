{{-- A tile for Snipe-IT's Admin Settings grid, linking to the OIDC group
     manager. Injected after the SAML tile by examples/patch-settings-index.php
     (or include it manually in resources/views/settings/index.blade.php). --}}
@if(config('oidc.enabled'))
  <div class="col-md-4 col-lg-3 col-sm-6 col-xl-1">
    <div class="admin box box-default">
      <div class="box-body text-center">
        <h5>
          <a href="{{ route('oidc.admin.groups.index') }}" class="settings_button">
            <i class="fas fa-users-cog fa-4x"></i>
            <br><br>
            <span class="name">{{ __('OIDC Groups') }}</span>
          </a>
        </h5>
        <p class="index-block">{{ __('Pick which OIDC groups sync to Snipe-IT groups') }}</p>
      </div>
    </div>
  </div>
@endif
