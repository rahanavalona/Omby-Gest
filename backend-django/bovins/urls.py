from rest_framework.routers import DefaultRouter
from .views import BovinViewSet, RaceViewSet

router = DefaultRouter()

router.register(
    r'bovins',
    BovinViewSet,
    basename='bovin'
)

router.register(
    r'races',
    RaceViewSet,
    basename='race'
)

urlpatterns = router.urls
