from rest_framework.routers import DefaultRouter

from dossiers_sanitaires.views import DossierSanitaireViewSet


router = DefaultRouter()

router.register(
    'dossiers-sanitaires',
    DossierSanitaireViewSet,
    basename='dossiers-sanitaires'
)

urlpatterns = router.urls