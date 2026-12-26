<?php

namespace App\Http\Controllers;

use App\Services\RentalSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PwaController extends Controller
{
    /**
     * Ikon PWA disematkan sebagai base64 agar repo hanya berisi file teks
     * dan ikon tetap dapat disajikan sebagai PNG asli lewat route dinamis.
     *
     * @var array<string, string>
     */
    private const ICONS = [
        'icon-192.png' => 'iVBORw0KGgoAAAANSUhEUgAAAMAAAADACAIAAADdvvtQAAAESUlEQVR4nO3dPW7cVhSG4ShIHVUpXMdVBK8j2kh2kdK7cO81eB9G'.
                'uvQpUrlIn2IAWbAsDsmPvOeQ8zyVAdsY6tx3LueHM7r7+bfff4C1fqw+AI5NQEQERERARAREREBEBEREQEQERERARAREREBEBERE'.
                'QEQERERARAREREBEBEREQEQERERARAREREBEBEREQEQERERARAREREBEBEREQEQERERARAREREBEBEREQEQERERARAREREBEBERE'.
                'QEQERERARAREREBEBEREQEQEROSn6gOY8uWvT9WH0ML9w2P1Ibzqrucv3ZXOSz0zaheQdKZ1y6jXYyD1XNVtRI0C6jaatloNqktA'.
                'rYbSX59xtQiozzgOpMnQWj+Nv/jlj89738S/H941OZJvzDywQvU70PQ9acyazbmV8fVcvdEOm1B9QBNGrtn0bZXUU37TcxQHNHEf'.
                'Gj+4126xfAknDqB8E2q6A1Wt2cvbLa/noslhvNQ0II5CQEQERERARAREREBEBEREQEQERERARAREREBEBEREQEQERKQ4oG4fkzuc'.
                '8gFu/MnUDS+QK7mE6rsXsXe4mGvbq+s3zG6bgHa6sHLwyk0sUm1D+302Iy8pDWjva3KHrdzVRapqaO9P9oQNRQGNuaLb58IGWJ3R'.
                'yoDKPwzA5tY1tOZZmHpOad2yeh2Ir1Y0tDgg2w/PLQtIPae3dImdwogsCMj2cyMWLbQdiIiAiMwNyPnrpsxfbjsQEQERafElm6+9'.
                'C+O8edF5PpUBXX337ukfdJjUeIeYT9kpbNF7v+UXbo53lPkU7EDrftrL/7qFrehY8xm9A4X3ldNvRYebz9CANvnxTtzQEeczLqAN'.
                'f7BTNnTQ+XgdiMiggDa/T5xsEzrufFq8kHjxz59/P/35zfu3hUfSU8/5zP1URvL88Oq94flonrs6pnM8q+85n5l7WP1joNemM/1X'.
                't6P5fIoDujqCDjMq1H8+uwe066O5EzyUPvp8Knegmfee8jtZlUPMp/4xEIc2N6ATnCyYb/5y24GICIjIgoA2P4vNfDm1z6uug1XN'.
                'Z9FCL9uBVjS064vFJ3glutt8li5x8Sns6r3nZrefi/7zWRzQyBNZ+XQ6GDmfFYs76Cvu5hzZ0nebT3D+etJhPuu2hpWXc9w/PG6+'.
                'fvababvOZ/SXbD6Zn9G2574zbT8XVfMJbzd9EH3/8OhF6uOq/6Lxb0yHv1Vq59t+LobNp92vOuBmeSuDiICICIiIgIgIiIiAiAiI'.
                'iICICIiIgIgIiIiAiAiIiICICIiIgIgIiIiAiAiIiICICIiIgIgIiIiAiAiIiICICIiIgIgIiIiAiAiIiICICIiIgIgIiIiAiAiI'.
                'iICICIiIgIgIiIiAiAiIyN1/H3+tPgYOzA5EREBEBEREQEQERERARAREREBEBEREQEQERERARAREREBEBEREQEQERERARAREREBE'.
                'BEREQEQEROR/ergbM475fi8AAAAASUVORK5CYII=',
        'icon-512.png' => 'iVBORw0KGgoAAAANSUhEUgAAAgAAAAIACAIAAAB7GkOtAAANPklEQVR4nO3dPZJbxxmGUdDFmIwUOLYjsrQOciPahUPvQrnXwH2o'.
                'mDl3oEiBcwdwTY0GMyCA2z9f93tOKpFz0fhuP7cHQ/Ldh09fTgDk+cvsCwBgDgEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAo'.
                'AQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCA'.
                'UAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUA'.
                'AKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBK'.
                'AABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAg'.
                'lAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkA'.
                'QCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQS'.
                'AIBQAgAQSgAAQgkAQCgBAAglAACh3s++AO72x/dvsy8BXvfx89fZl8Ad3n349GX2NfADdnwWpQfFCUBd9n22oQQ1CUBFtn62JAPV'.
                'CEAttn62JwN1CEAVtn6iyEAFfgy0BLs/acx8BQIwnzuBTCZ/Ot8CmskNACffDprHCWAauz+cuRdmEYA5TDw8546YQgAmMOtwyX0x'.
                'ngCMZsrhLe6OwQRgKPMN17lHRhIAgFACMI5HG7iFO2UYARjETMPt3C9jCMAIphnu5a4ZwL8Itqqffvlt9iVM8PuvP0/86plrfqO5'.
                'bw2P8VdBdNf2QcYedDZyu7Hmd2n71vhbIrpyAliGbei582r0zoA1f8CYt4YmfAbQV6vHfzvRq7ouizU/otXq+SSgKyeA6mxD1/V4'.
                '3rTmTTgK1OcE0NHxhxc70Y0aLpQ1b+v4ejoE9CMAAKEEoC6PondpslzWvAerWpYA9HLw3OqeecDBRbPm/RxcW98F6kQAAEIJQEUe'.
                'RR/28NJZ896scEECABBKAABCCUAXRz6zclI+6IEFtOZjHFlnnwP3IAAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAg'.
                'lAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkA'.
                'QCgBAAglAAChBKCLj5+/zr4E2Ip7qgcBAAglAAChBAAglAAAhBKAXh7+zOr3X39ueyVpHlhAaz7Gw+vsE+BOBAAglAAAhBKAjnwX'.
                'aLyHl86a9+b7PwUJAECodx8+fZl9DV388f3b7Es46qdffpt9CYs5/hRvzTvZ4IC15UFknwBssONfsh/drtUWY82b22D3v7RHD97P'.
                'voCjttz3geKedp6lS7DwCSBk6/dAeou2z5jWvKEtH/8vLZqBJQMQsvU/Z0t6S7/9xZofFLL1P7dcBhYLQODW/8R+dKn3FmPNHxa4'.
                '+z9ZKAPLBCB563/OlnQ2cn+x5ndJ3vqfWyIDawTA7n8pc1eau7lkrvmN7PuX6jegegBs/cDSKmeg9J8EtvsDq6u8j9UNQOVVA7hd'.
                '2d2saADKrhfAA2ruaRUDUHOlAI4ouLOVC0DBNQJootr+VisA1VYHoK1Su1yhAJRaF4BO6ux1VQJQZ0UAeiuy45UIQJG1ABimwr5X'.
                'IgAAjDc/ABUyCDDe9N1vcgCmv36AiebugfNPAABMMTMAHv8BJu6ETgAAoaYFwOM/wNms/dAJACDUnAB4/Ad4bsqu6AQAEGpCADz+'.
                'A1wavzc6AQCEEgCAUKMD4Ps/AG8ZvEM6AQCEEgCAUAIAEEoAAEINDYBPgAGuG7lPOgEAhBIAgFACABBKAABCCQBAKAEACPV+9gVk'.
                '+fj56y3/m5+XZUvmvxoB6OvGib/+q9wPLMr8FycAXTw29z/83dwJLMH8r0IAGms7+q/+5m4DyjL/axGAZrqO/uUXchtQivlfkQA0'.
                'MGz0L7+o24DpzP+6BOCQKaN/eQFuA6Yw/6vz5wAeN336n9S5EnLUmbo6V7IcJ4BHFBw4j0IMY/634QRwt4LT/6TytbGHyjNW+dpq'.
                'EoD71J+w+lfIuupPV/0rLEUA7rDKbK1ynaxllbla5TorEIBbrTVVa10t9a01UWtd7UQCcJMV52nFa6amFWdpxWseTwB+bN1JWvfK'.
                'qWPdKVr3yocRgB9YfYZWv37mWn1+Vr/+3gTgmj2mZ49XwXh7TM4er6ITAXjTTnOz02thjJ1mZqfX0pYAAIQSgNft98iw3yuin/2m'.
                'Zb9X1IQAvGLXWdn1ddHWrnOy6+s6QgAAQgnAS3s/Juz96jhu7wnZ+9U9QAAAQvn3AP5kzAPCf/7x77f+01//+ffeX/3j56/+2nRe'.
                'Zf7TCMA4V+b+8v8ZcCfASOa/oHcfPn0Z9sWKh7ff488to/+qfrdB8feC8cx/HcM+q/AZQHcPT//BXwsVmP/KBOD/OiX3+AR3ugf8'.
                'OATPmf9MAtBRq9n1HMSKzH99AtBL26l1D7AW878EATidOpwHe8xr89/TKZgz8x9LANrr97TiOYj6zP9CBKCx3jPqHqAy878WAQAI'.
                'JQAtjXk88RBETeZ/OQIQ/VlQ8mvnLHkGkl/72dAAWG6A60buk04AzYw8mToFU435X5EAAIQSAIBQAgAQanQAfA4M8JbBO6QTAEAo'.
                'AQAINSEAvgsEcGn83ugEABBqTgC2PAT0+wes534tuIX5P2jKrugEABBqWgDqHAL++P5t9iVMk/zaOUuegTqvfdZ+6ATQ0piT6Zbn'.
                'XzZg/pczMwB1DgEAs0zcCZ0AGuv9eOLxh8rM/1omB2DLQ0C/GTX91Gf+7zJ3D5x/AqjQgOafBfWY1Oa/Z51PwJjL/M8yffebH4Bd'.
                'tZ3XLZ992Jj5X0KJAEzPYCetptb0syLzf12Ffa9EAE4F1qLTefD47Haa/grnX+ow/4NN3/HOqgTgVGZFmjsywbs++5DD/F+qs9e9'.
                '+/Dpy+xr+JO5Ze76xtz1L1l3Hf3pjz/UZP4HqLP7n06n97Mv4KWPn7/uuj09zfSVO2HXRx4w/6diu/+p4AngbGIDqr1Dze3aV5ow'.
                '//0UXNtCnwE8V3ClAB5Wc08rGoDTvPXa+wF571fHcXtPyKxXV3P3P1UOwKnwqgHcqPI+VvQzgBfGd7vye/awvR/uaMj8N1F/GUuf'.
                'AJ6MX8f99sr9XhH97Dctdv9Xlfsx0LecV3O/uQQ2s8TWf7bGt4BeGJaBhd7I64STB5j/ey23YksG4GzMm7rcO3rJ7s/DzP+NFl2o'.
                'hQNwNuDdXfStPbP7c5D5v27p9Vk+AE+6vtOLvsd2f5ow/5cWXZMX9gnAC83f++Xeb7s/DZn/5VbgFtsGAIDr1vhzAAA0JwAAoQQA'.
                'IJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJ'.
                'AEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACE'.
                'EgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEA'.
                'CCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFAC'.
                'ABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAACh'.
                'BAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEevfff/1t9jUAMIETAEAoAQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAA'.
                'QgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAoAQAIJQAAoQQAIJQA'.
                'AIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABBKAABCCQBAKAEACCUAAKEEACCUAACEEgCAUAIAEEoAAEIJAEAo'.
                'AQAIJQAAoQQAIJQAAIQSAIBQAgAQSgAAQgkAQCgBAAglAAChBAAglAAAhBIAgFACABDqfz4y4ZSSUr4bAAAAAElFTkSuQmCC',
        'icon-maskable-512.png' => 'iVBORw0KGgoAAAANSUhEUgAAAgAAAAIACAIAAAB7GkOtAAANKElEQVR4nO3dPZIcSRmA4RaxtmRhYIMlBeeQLsItMLkFPmfYexDr'.
                '4WNgrYGPoYjZQT0zGk13/eT3Po+7q5msrMx8q6b18+79x88XAHp+d/QAADiGAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAA'.
                'RAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECU'.
                'AABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkA'.
                'QJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABE'.
                'CQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQA'.
                'AEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBA'.
                'lAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJAECUAABECQBAlAAARAkAQJQAAEQJ'.
                'AEDUT0cPgJP69Zefjx4C9/Th05ejh8DpvHv/8fPRY+AUnPgpesBFAHDuxylBmQB0Ofp5IANNAlDk6OdJMlAjAC2Ofr5LBjr8NtAQ'.
                'pz+vYZ10CECFXc3rWS0RfgQ0n83Mm/lx0GzeAIZz+nML62c2AZjM7uV2VtFgAjCWfcu9WEtTCcBMdiz3ZUWNJAAD2atswbqaRwAA'.
                'ogRgGo9pbMfqGkYARrE/2Zo1NokAzGFnsg8rbQz/Ihgv+f1f/nn0EA7wn7//+cDvfvc5P/ZyODN/FcQQ930oa5771/Y8OneY8/te'.
                'jr8lYgBvAPwfR/9jX2dj6wzsNuf7XA4L8RnABPd6/Hf6P2nTadl/zu/1HX0SMIA3AC4XR//3bPHsfOCcexXgK28Ay7v9Qczp/0p3'.
                'nKgzzPntY/ASsDoBAIgSgLozPIou5C7TdZ45P89IOIQArO3Gd3D7/w1unLSzzfmN4/FToKUJAECUAHSd7VF0IW+eunPO+TlHxQ4E'.
                'ACBKAACiBGBht3z+5q3/Rm+YwDPP+S1j8znwugQAIEoAAKIEACBKAACiBAAgSgAAogQAIEoAAKIEACBKAACiBAAgSgAAogQAIEoA'.
                'AKIEACBKAACiBAAgSgAAogQAIEoAAKIEACBKAACiBAAgSgAAogQAIEoAAKIEACBKAACiBAAgSgAAogQAIEoAAKIEACBKABb24dOX'.
                'o4cA1uHCBAAgSgAAogQAIEoAAKIEYG1v/vztP3//831HUvOGCTzznL95bD4BXpoAAEQJAECUACzPT4H29+apO+ec+/lPlgAARL17'.
                '//Hz0WNY2K+//Hz0EG71+7/88+ghLOb2p/hTzfk5X0p+iBeRNxOAHzPgxL92qvPo5O51XJ5kzgec/tf04PV+OnoAaxh57sNID7tV'.
                'Cb7LG8B3RI7+kzyQntx9n5cPn/ORj//XZOAFAvCsyNH/2OFH0mltd1YeMueRo/8xGXiSADwhePQ/0IBrWx+XO8958PR/IAPfEID/'.
                'Uz76H5OBr/Y8K3eY8/LR/5gMPBCA3zj9rzVLcOxBefc5d+5f04CvBOBycfRDkgz4k8BOf4iy9+sBsAKgLH4CpAMQv/fApX0OdANQ'.
                'vuvAY9nTIBqA7P0GntQ8E4oBaN5p4GXBkyEXgOA9Bl6pdj60AlC7u8CPSp0SoQCk7ivwZp2zIhQAAB6rBKCTdOB2kRMjEYDIvQTu'.
                'qHBuJAIAwLX5AShkHNjC+NNjfgAAeNLwAIwPOLCp2WfI8AAA8JzJAZidbmAfg0+SyQEA4AVjAzA42sDOpp4nYwMAwMsEACBqZgCm'.
                'vq8BRxl5qswMAADfJQAAUQIAECUAAFEDAzDysxrgcPPOloEBAOA1BAAgSgAAogQAIEoAAKIEACDqp6MHwP19+PTlNf/bvN/TxptZ'.
                'M00CMMErd+/Lv8reTrFmuAjA0t62h7/71ezqwawZHhOAJd13Gz/5xW3pYawZrgnAYjbdxtffyJYewJrhOQKwjN228fU3taUXZc3w'.
                'MgFYwCHb+HoAtvRCrBlew58DOLvDd/KD84yEl53nTp1nJDzJG8B5nXDzeKw7OWuGH+IN4KROuJMfnHlsZWe+L2ceW5kAnNH5d8v5'.
                'R1hz/jty/hEGCcDprLJPVhlnwSr3YpVxdgjAuay1Q9Ya7VRr3YW1RjueAJzIintjxTFPsuL8rzjmqQTgLNbdFeuOfHXrzvy6Ix9G'.
                'AE5h9f2w+vhXtPqcrz7+GQTgeDN2woyrWMWM2Z5xFUsTgINN2gOTruXMJs3zpGtZkQAARAnAkeY9/sy7orOZN8PzrmghAnCYqet+'.
                '6nWdwdS5nXpd5ycAAFECcIzZjzyzr+4os2d19tWdlgAARPn3AA6wz8POv//6r+f+0x/+9qetv/uHT1/8FfB3ZM2wBQGY5oU9fP3/'.
                '7LCrOT9rJuvd+4+fjx7DnZ38IWK7R7nXbOMnbbelT34vVmHNnMewzyp8BjDEm3fyjb+WdVkzCMCuNnp8uH03brSfhz0uHcKaYTsC'.
                'sLx77UPPdB3WDF8JwNruuwPt5wJrhgcCsJ+7v9tusffu/jW90d/CmmFTArCq7Z68PNNNZc3wDQFY0tb7zX6ex5rhmgAARAnAevZ5'.
                '1PJAN4k1w5MEYCflz7XK136L8ryVr31PAwNg6QBbmHe2DAzAbHu+ZXujn8Ga4TkCABAlAABRAgAQNTMA8z6rAY418lSZGQAAvksA'.
                'AKLGBmDk+xpwiKnnydgAAPCyyQEYGe3t/jHuY78X27FmbjTyJPlqcgAAeMHwAJwn3b/+8vPRQzhM+dpvUZ6381z7ec6QLQwPwEj7'.
                'vGWPfJfPsmZ40vwAzA44sJ3xp8f8AIy09aOWR7l5rBmuJQIwMuPb7Tc7eSpr5oeMPDe+kQjA5Rz38u6fa22x6+7+Nc/zad6KrJmj'.
                'nOHE2EElAFPdd++NfI7jG9YMD0IBmJr0e+1AO7nDmnnZ1LPiWigAlxPc143ebW/fhxvt5DO8y6/OmtnZ4afEnloBuMy9u7fsxqnP'.
                'cbzMmrk29Xx4zrv3Hz8fPYYDHPuUseki+6F/lXvTbXz4o9wk1swOaqf/5XL56egBHOPDpy9Tj6eH/fnCrp76+MbbWDOX5Ol/yb4B'.
                'fHVgA8avtql9PZA1s53xc/uc3GcAj2XvOvCgfA6kA3A57t7PfkCefXVHmT2rR11d+fS/CMAlvwIgy95Pfwbwjf2fQUauv9kPqoez'.
                'Zu5i5DS+gTeA3+y/JuadlfOu6GzmzbDT/0DR3wb6nK8rY94eAy6O/it+BPSs3TIwZlEK526smR81ZsbuSwC+Y58FOmB1Ov13Zs28'.
                '0oCJ2o4AvMoOK3XpZer0P4Q187Kl52cfAvBjNl21i65Xp/+BrJlri87JIQTgJndfx8utXaf/4ayZ5WbgPAQAIMqfAwCIEgCAKAEA'.
                'iBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAo'.
                'AQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIA'.
                'gCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCI'.
                'EgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgB'.
                'AIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCAKAEAiBIAgCgBAIgSAIAoAQCIEgCA'.
                'KAEAiBIAgCgBAIgSAIAoAQCIEgCAqHf//ccfjx4DAAfwBgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABR'.
                'AgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUA'.
                'AFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAECUAAFECABAlAABRAgAQ'.
                'JQAAUQIAECUAAFECABAlAABRAgAQJQAAUQIAEPU/WpThlGQN+TcAAAAASUVORK5CYII=',
        'apple-touch-icon.png' => 'iVBORw0KGgoAAAANSUhEUgAAALQAAAC0CAIAAACyr5FlAAAD20lEQVR4nO3dPXLTQACG4YShhoqCGioYzgEX4RaU3IKeM3APho6e'.
                'goqCniIzHsbxJ69kaX+k5ykTTyTtvl7ZiuLcP3vz/g4uedJ6B+iXOIjEQSQOInEQiYNIHETiIBIHkTiIxEEkDiJxEImDSBxE4iAS'.
                'B5E4iMRBJA4icRCJg0gcROIgEgeROIjEQSQOInEQiYNIHETiIBIHkTiIxEEkDiJxEImDSBxE4iASB5E4iMRBJA4icRCJg0gcROIg'.
                'etp6By778+Nb612o6vnbD6134YL7rv5T09GaeKyrSjo6rSjjrrNB6GLl6GpEOtHDEtJ+5VDGRT0MS/s46Fbj08rE8+PFx+8bbfT3'.
                'l3clD9tuB85M7E/bk0vLOFIZdWZlYkqqZfG/tD8N++jutFJtYtKGmpTRcLsTuouDfjSL4+I5pfKz5/Hm2j59L2694dsWKweROIjE'.
                'QSQOInEQiYNIHETiIBIHkTiIxEEkDiJxEDWLo4cbaIfgZh96tNptgmvddlDzjoqLd+Y1vKWj8ObWq9ZabG79c8ge7qDnzGlSbqxk'.
                '+cqxXRZuMF7X4kQWxlFhwfCnCSta1seSOJxKRrSgj9nvVpQxqAUTNy8OZQxt7vTNiEMZOzBrEl0EIyqNw7KxG+VTaeUgEgdRURzO'.
                'KTtTOKFWDiJxELX8kNp0QfeYZ7EOR6NNHNPX+R++e5xEuh2N2nGU//rnCIl0PhpVX3Ms+MXgjm817X806sWx+MB22ccQo1EpjhsP'.
                'aWd9jDIaNeJY5WB208dAo7F5HCsexg76GGs0XAQj2vat7NW6f336efaVl59fT//Acd/cDjcaLVeOx2ORvngEHY5GszgmDvuAffQ5'.
                'GhvGMbGKXj3giQcM+rJ0xNFosHIUPhUOsn70PBrerRAVxTHoSk5SOKFWDiJxEJXGseKZZfrCztyHja7+aJRP5YYrx8TFu6uHOvGA'.
                'Qa+QjjgaM+JY92XpxAEfZM34X7XRmDWJ81aOCn0csIwHFUZj7vRt/uEt6/Y06DnlpOFo1PjwlmWboa1lU7bwBWn5xlZ8ro++bNw1'.
                'Go3aHxh3UriLty82OyjjpNpoNPuoyTNXd/eWHd1TGQ82HY21zvurxcH+uHxOJA4icRCJg0gcROIgEgeROIjEQSQOInEQiYNIHETi'.
                'IBIHkTiIxEEkDiJxEImDSBxE4iASB5E4iMRBJA4icRCJg0gcROIgEgeROIjEQSQOInEQiYNIHETiIBIH0f3fr69a7wOdsnIQiYNI'.
                'HETiIBIHkTiIxEEkDiJxEImDSBxE4iASB5E4iMRBJA4icRCJg0gcROIgEgeROIj+AVIyDbUO5yQiAAAAAElFTkSuQmCC',
    ];

    public function manifest(RentalSettings $settings): JsonResponse
    {
        $name = trim((string) ($settings->all()['name'] ?? '')) ?: 'Rental Mobil';

        return response()->json([
            'name' => $name,
            'short_name' => mb_strlen($name) > 12 ? 'Rental Mobil' : $name,
            'description' => 'Sewa mobil mudah: booking online, pembayaran jelas, dan unit terpantau GPS selama masa sewa.',
            'lang' => 'id',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'theme_color' => '#0e2a47',
            'background_color' => '#0e2a47',
            'icons' => [
                ['src' => '/pwa/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/pwa/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/pwa/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ])->header('Content-Type', 'application/manifest+json');
    }

    public function icon(string $name): Response
    {
        abort_unless(isset(self::ICONS[$name]), 404);

        $png = base64_decode(self::ICONS[$name], true);
        abort_if($png === false, 500);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Length' => (string) strlen($png),
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function offline(): View
    {
        return view('pwa.offline');
    }
}
